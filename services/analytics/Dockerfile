FROM rust:1.100.1-alpine3.24 AS build
RUN apk add --no-cache musl-dev pkgconfig openssl-dev
WORKDIR /build
COPY . .
RUN if [ -f Cargo.lock ]; then cargo build --locked --release; else cargo build --release; fi

FROM alpine:3.24
RUN apk add --no-cache ca-certificates libgcc
RUN addgroup -S app && adduser -S -G app app
COPY --from=build /build/target/release/community-analytics /usr/local/bin/community-analytics
USER app
EXPOSE 8090
ENTRYPOINT ["/usr/local/bin/community-analytics"]
