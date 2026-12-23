<?php

namespace App\Filament\Resources\Neighborhoods;

use App\Filament\Resources\Neighborhoods\Pages\CreateNeighborhood;
use App\Filament\Resources\Neighborhoods\Pages\EditNeighborhood;
use App\Filament\Resources\Neighborhoods\Pages\ListNeighborhoods;
use App\Models\Neighborhood;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NeighborhoodResource extends Resource
{
    protected static ?string $model = Neighborhood::class;
    protected static ?string $recordTitleAttribute = 'code';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map';
    protected static string|\UnitEnum|null $navigationGroup = 'Data Wilayah';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'RT/RW';
    protected static ?string $pluralModelLabel = 'Data RT/RW';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Wilayah RT/RW')->columns(2)->schema([
                TextInput::make('code')->label('Kode wilayah')->required()->maxLength(30)->unique(ignoreRecord: true),
                TextInput::make('rt_number')->label('Nomor RT')->maxLength(8),
                TextInput::make('rw_number')->label('Nomor RW')->maxLength(8),
                TextInput::make('leader_name')->label('Ketua RT')->maxLength(120),
                TextInput::make('phone')->label('Nomor telepon')->tel()->maxLength(30),
                Textarea::make('address')->label('Alamat wilayah')->columnSpanFull(),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('code')->label('Kode')->searchable()->sortable(),
            TextColumn::make('rt_number')->label('RT'),
            TextColumn::make('rw_number')->label('RW'),
            TextColumn::make('leader_name')->label('Ketua RT')->searchable(),
            TextColumn::make('family_cards_count')->label('Jumlah KK')->counts('familyCards'),
            TextColumn::make('is_active')->label('Status')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Nonaktif')->color(fn (bool $state): string => $state ? 'success' : 'gray'),
        ])->filters([TrashedFilter::make(), TernaryFilter::make('is_active')->label('Aktif')])
            ->recordActions([EditAction::make(), RestoreAction::make(), DeleteAction::make()->visible(fn ($record): bool => ! $record->trashed())])
            ->defaultSort('code')
            ->paginated([10, 25, 50]);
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
            'index' => ListNeighborhoods::route('/'),
            'create' => CreateNeighborhood::route('/create'),
            'edit' => EditNeighborhood::route('/{record}/edit'),
        ];
    }
}
