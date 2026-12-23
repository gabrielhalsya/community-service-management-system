use axum::{
    extract::State,
    http::{header::AUTHORIZATION, HeaderMap, StatusCode},
    response::IntoResponse,
    routing::get,
    Json, Router,
};
use serde::Serialize;
use sqlx::{postgres::PgPoolOptions, PgPool, Row};
use std::{env, net::SocketAddr, time::Duration};
use subtle::ConstantTimeEq;
use tower_http::trace::TraceLayer;
use tracing::{error, info};

#[derive(Clone)]
struct AppState {
    pool: PgPool,
    service_token: String,
}

#[derive(Debug, Serialize)]
struct PopulationSummary {
    total_residents: i64,
    male_residents: i64,
    female_residents: i64,
    total_family_cards: i64,
    total_neighborhoods: i64,
    total_surveys: i64,
    source: &'static str,
}

#[tokio::main]
async fn main() -> Result<(), Box<dyn std::error::Error>> {
    tracing_subscriber::fmt()
        .with_env_filter(env::var("RUST_LOG").unwrap_or_else(|_| "info,tower_http=info".into()))
        .init();

    let database_url = required_env("DATABASE_URL")?;
    let service_token = required_env("SERVICE_TOKEN")?;
    if service_token.len() < 32 {
        return Err("SERVICE_TOKEN must contain at least 32 characters".into());
    }

    let max_connections = env::var("MAX_DB_CONNECTIONS")
        .ok()
        .and_then(|value| value.parse::<u32>().ok())
        .filter(|value| *value > 0 && *value <= 64)
        .unwrap_or(5);

    let pool = PgPoolOptions::new()
        .max_connections(max_connections)
        .acquire_timeout(Duration::from_secs(3))
        .connect(&database_url)
        .await?;

    sqlx::query("SELECT 1").execute(&pool).await?;

    let state = AppState { pool, service_token };
    let app = Router::new()
        .route("/healthz", get(health))
        .route("/internal/v1/analytics/population", get(population_summary))
        .with_state(state)
        .layer(TraceLayer::new_for_http());

    let address: SocketAddr = env::var("BIND_ADDRESS")
        .unwrap_or_else(|_| "0.0.0.0:8090".into())
        .parse()?;
    let listener = tokio::net::TcpListener::bind(address).await?;
    info!(%address, "Community analytics service listening");

    axum::serve(listener, app)
        .with_graceful_shutdown(shutdown_signal())
        .await?;

    Ok(())
}

async fn health(State(state): State<AppState>) -> impl IntoResponse {
    match sqlx::query("SELECT 1").execute(&state.pool).await {
        Ok(_) => (StatusCode::OK, Json(serde_json::json!({ "status": "ok" }))),
        Err(error) => {
            error!(error = %error, "analytics database health check failed");
            (
                StatusCode::SERVICE_UNAVAILABLE,
                Json(serde_json::json!({ "status": "unavailable" })),
            )
        }
    }
}

async fn population_summary(
    State(state): State<AppState>,
    headers: HeaderMap,
) -> Result<Json<PopulationSummary>, StatusCode> {
    if !authorized(&headers, &state.service_token) {
        return Err(StatusCode::UNAUTHORIZED);
    }

    let row = sqlx::query(
        "SELECT total_residents, male_residents, female_residents, total_family_cards, total_neighborhoods, total_surveys FROM analytics_population_summary",
    )
    .fetch_one(&state.pool)
    .await
    .map_err(|error| {
        error!(error = %error, "population aggregation query failed");
        StatusCode::SERVICE_UNAVAILABLE
    })?;

    Ok(Json(PopulationSummary {
        total_residents: row.try_get("total_residents").unwrap_or_default(),
        male_residents: row.try_get("male_residents").unwrap_or_default(),
        female_residents: row.try_get("female_residents").unwrap_or_default(),
        total_family_cards: row.try_get("total_family_cards").unwrap_or_default(),
        total_neighborhoods: row.try_get("total_neighborhoods").unwrap_or_default(),
        total_surveys: row.try_get("total_surveys").unwrap_or_default(),
        source: "rust-postgresql",
    }))
}

fn authorized(headers: &HeaderMap, expected_token: &str) -> bool {
    let Some(value) = headers.get(AUTHORIZATION).and_then(|value| value.to_str().ok()) else {
        return false;
    };
    let Some(provided_token) = value.strip_prefix("Bearer ") else {
        return false;
    };

    provided_token.len() == expected_token.len()
        && bool::from(provided_token.as_bytes().ct_eq(expected_token.as_bytes()))
}

fn required_env(name: &str) -> Result<String, Box<dyn std::error::Error>> {
    let value = env::var(name).map_err(|_| format!("{name} is required"))?;
    if value.trim().is_empty() {
        return Err(format!("{name} cannot be empty").into());
    }
    Ok(value)
}

async fn shutdown_signal() {
    #[cfg(unix)]
    {
        use tokio::signal::unix::{signal, SignalKind};

        let mut terminate = match signal(SignalKind::terminate()) {
            Ok(signal) => signal,
            Err(error) => {
                error!(error = %error, "could not register SIGTERM handler");
                let _ = tokio::signal::ctrl_c().await;
                info!("shutdown signal received");
                return;
            }
        };

        tokio::select! {
            _ = tokio::signal::ctrl_c() => {},
            _ = terminate.recv() => {},
        }
    }

    #[cfg(not(unix))]
    let _ = tokio::signal::ctrl_c().await;

    info!("shutdown signal received");
}

#[cfg(test)]
mod tests {
    use super::*;
    use axum::http::header::AUTHORIZATION;

    #[test]
    fn authorization_requires_exact_bearer_token() {
        let mut headers = HeaderMap::new();
        headers.insert(AUTHORIZATION, "Bearer correct-secret".parse().unwrap());
        assert!(authorized(&headers, "correct-secret"));
        assert!(!authorized(&headers, "different-secret"));
    }

    #[test]
    fn authorization_rejects_missing_or_malformed_header() {
        let mut headers = HeaderMap::new();
        assert!(!authorized(&headers, "correct-secret"));
        headers.insert(AUTHORIZATION, "Basic correct-secret".parse().unwrap());
        assert!(!authorized(&headers, "correct-secret"));
    }
}
