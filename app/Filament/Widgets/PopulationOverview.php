<?php

namespace App\Filament\Widgets;

use App\Services\PopulationSummary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PopulationOverview extends BaseWidget
{
    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $summary = app(PopulationSummary::class)->get();

        return [
            Stat::make('Total penduduk', number_format((int) ($summary['total_residents'] ?? 0), 0, ',', '.'))
                ->description('Data penduduk aktif'),
            Stat::make('Laki-laki', number_format((int) ($summary['male_residents'] ?? 0), 0, ',', '.')),
            Stat::make('Perempuan', number_format((int) ($summary['female_residents'] ?? 0), 0, ',', '.')),
            Stat::make('Kartu keluarga', number_format((int) ($summary['total_family_cards'] ?? 0), 0, ',', '.')),
            Stat::make('Wilayah RT/RW', number_format((int) ($summary['total_neighborhoods'] ?? 0), 0, ',', '.')),
            Stat::make('Catatan survei', number_format((int) ($summary['total_surveys'] ?? 0), 0, ',', '.')),
        ];
    }
}
