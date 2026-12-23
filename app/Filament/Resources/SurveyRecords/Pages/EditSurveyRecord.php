<?php

namespace App\Filament\Resources\SurveyRecords\Pages;

use App\Filament\Resources\SurveyRecords\SurveyRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditSurveyRecord extends EditRecord
{
    protected static string $resource = SurveyRecordResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (filled($data['resident_id'] ?? null) && filled($data['family_card_id'] ?? null)) {
            throw ValidationException::withMessages([
                'family_card_id' => 'Pilih penduduk atau kartu keluarga, bukan keduanya.',
            ]);
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [RestoreAction::make(), DeleteAction::make()->visible(fn ($record): bool => ! $record->trashed())];
    }
}
