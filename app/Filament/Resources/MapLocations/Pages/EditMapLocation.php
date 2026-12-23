<?php

namespace App\Filament\Resources\MapLocations\Pages;

use App\Filament\Resources\MapLocations\MapLocationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditMapLocation extends EditRecord
{
    protected static string $resource = MapLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [RestoreAction::make(), DeleteAction::make()->visible(fn ($record): bool => ! $record->trashed())];
    }
}
