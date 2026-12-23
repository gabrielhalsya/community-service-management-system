<?php

namespace App\Providers;

use App\Models\FamilyCard;
use App\Models\MapLocation;
use App\Models\Neighborhood;
use App\Models\Resident;
use App\Models\SurveyRecord;
use App\Models\User;
use App\Observers\AuditObserver;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bindings are registered lazily by Laravel's container.
    }

    public function boot(): void
    {
        foreach ([Resident::class, FamilyCard::class, Neighborhood::class, SurveyRecord::class, MapLocation::class, User::class] as $model) {
            $model::observe(AuditObserver::class);
        }

        Event::listen(Login::class, static function (Login $event): void {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });
    }
}
