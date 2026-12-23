<?php

namespace App\Services;

use App\Models\FamilyCard;
use App\Models\Neighborhood;
use App\Models\Resident;
use App\Models\SurveyRecord;
use Illuminate\Support\Facades\Cache;

class PopulationSummary
{
    public function get(): array
    {
        return Cache::remember('dashboard.population-summary.v1', now()->addMinute(), function (): array {
            $summary = app(RustAnalyticsClient::class)->populationSummary();

            if ($summary !== null) {
                return $summary;
            }

            return [
                'total_residents' => Resident::query()->where('record_status', 'active')->count(),
                'male_residents' => Resident::query()->where('record_status', 'active')->where('gender', 'male')->count(),
                'female_residents' => Resident::query()->where('record_status', 'active')->where('gender', 'female')->count(),
                'total_family_cards' => FamilyCard::query()->where('record_status', 'active')->count(),
                'total_neighborhoods' => Neighborhood::query()->where('is_active', true)->count(),
                'total_surveys' => SurveyRecord::query()->count(),
                'source' => 'laravel-postgresql-fallback',
            ];
        });
    }
}
