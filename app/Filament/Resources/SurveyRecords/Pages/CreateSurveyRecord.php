<?php

namespace App\Filament\Resources\SurveyRecords\Pages;

use App\Filament\Resources\SurveyRecords\SurveyRecordResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CreateSurveyRecord extends CreateRecord
{
    protected static string $resource = SurveyRecordResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (filled($data['resident_id'] ?? null) && filled($data['family_card_id'] ?? null)) {
            throw ValidationException::withMessages([
                'family_card_id' => 'Pilih penduduk atau kartu keluarga, bukan keduanya.',
            ]);
        }

        $data['created_by'] = Auth::id();

        return $data;
    }
}
