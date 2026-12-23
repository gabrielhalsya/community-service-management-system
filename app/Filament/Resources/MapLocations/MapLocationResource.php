<?php

namespace App\Filament\Resources\MapLocations;

use App\Filament\Resources\MapLocations\Pages\CreateMapLocation;
use App\Filament\Resources\MapLocations\Pages\EditMapLocation;
use App\Filament\Resources\MapLocations\Pages\ListMapLocations;
use App\Models\MapLocation;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MapLocationResource extends Resource
{
    protected static ?string $model = MapLocation::class;
    protected static ?string $recordTitleAttribute = 'name';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';
    protected static string|\UnitEnum|null $navigationGroup = 'Data Wilayah';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'Lokasi peta';
    protected static ?string $pluralModelLabel = 'Lokasi peta';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi lokasi')->columns(2)->schema([
                TextInput::make('name')->label('Nama lokasi')->required()->maxLength(160),
                Select::make('category')->label('Kategori')->options(['office' => 'Kantor pemerintahan', 'education' => 'Pendidikan', 'health' => 'Kesehatan', 'worship' => 'Tempat ibadah', 'public_facility' => 'Fasilitas umum', 'other' => 'Lainnya'])->required(),
                TextInput::make('latitude')->label('Latitude')->numeric()->minValue(-90)->maxValue(90),
                TextInput::make('longitude')->label('Longitude')->numeric()->minValue(-180)->maxValue(180),
                Textarea::make('address')->label('Alamat')->columnSpanFull(),
                Textarea::make('description')->label('Keterangan')->columnSpanFull(),
                Toggle::make('is_public')->label('Disetujui untuk publikasi')->default(false)->helperText('Penampil peta publik belum tersedia pada versi ini.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama lokasi')->searchable()->sortable(),
            TextColumn::make('category')->label('Kategori')->badge(),
            TextColumn::make('latitude')->label('Latitude')->toggleable(),
            TextColumn::make('longitude')->label('Longitude')->toggleable(),
            TextColumn::make('is_public')->label('Publik')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Ya' : 'Tidak')->color(fn (bool $state): string => $state ? 'success' : 'gray'),
        ])->filters([
            TrashedFilter::make(),
            SelectFilter::make('category')->options(['office' => 'Kantor pemerintahan', 'education' => 'Pendidikan', 'health' => 'Kesehatan', 'worship' => 'Tempat ibadah', 'public_facility' => 'Fasilitas umum', 'other' => 'Lainnya']),
        ])->recordActions([EditAction::make(), RestoreAction::make(), DeleteAction::make()->visible(fn ($record): bool => ! $record->trashed())])->defaultSort('name')->paginated([10, 25, 50]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMapLocations::route('/'),
            'create' => CreateMapLocation::route('/create'),
            'edit' => EditMapLocation::route('/{record}/edit'),
        ];
    }
}
