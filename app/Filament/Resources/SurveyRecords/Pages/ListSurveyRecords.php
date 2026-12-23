<?php

namespace App\Filament\Resources\SurveyRecords\Pages;

use App\Filament\Resources\SurveyRecords\SurveyRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSurveyRecords extends ListRecords
{
    protected static string $resource = SurveyRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
