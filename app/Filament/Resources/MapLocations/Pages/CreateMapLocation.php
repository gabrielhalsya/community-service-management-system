<?php

namespace App\Filament\Resources\MapLocations\Pages;

use App\Filament\Resources\MapLocations\MapLocationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMapLocation extends CreateRecord
{
    protected static string $resource = MapLocationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();

        return $data;
    }
}
