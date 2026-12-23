<?php

namespace App\Filament\Resources\FamilyCards;

use App\Filament\Resources\FamilyCards\Pages\CreateFamilyCard;
use App\Filament\Resources\FamilyCards\Pages\EditFamilyCard;
use App\Filament\Resources\FamilyCards\Pages\ListFamilyCards;
use App\Models\FamilyCard;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FamilyCardResource extends Resource
{
    protected static ?string $model = FamilyCard::class;
    protected static ?string $recordTitleAttribute = 'kk_number_masked';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-identification';
    protected static string|\UnitEnum|null $navigationGroup = 'Data Kependudukan';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'Kartu Keluarga';
    protected static ?string $pluralModelLabel = 'Kartu Keluarga';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kartu Keluarga')->columns(2)->schema([
                TextInput::make('kk_number')->label('Nomor KK')->required()->tel()->maxLength(16)->regex('/^\\d{16}$/')->rules([fn (?FamilyCard $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                    $number = preg_replace('/\D+/', '', (string) $value) ?? '';
                    if (! preg_match('/^\d{16}$/', $number)) {
                        return;
                    }
                    $hash = FamilyCard::hashKkNumber($number);
                    $query = FamilyCard::withTrashed()->where('kk_number_hash', $hash);
                    if ($record) {
                        $query->where($record->getQualifiedKeyName(), '<>', $record->getKey());
                    }
                    if ($query->exists()) {
                        $fail('Nomor KK sudah terdaftar.');
                    }
                }]),
                Select::make('neighborhood_id')->label('RT/RW')->relationship('neighborhood', 'code')->searchable()->nullable(),
                TextInput::make('address')->label('Alamat')->columnSpanFull(),
                TextInput::make('postal_code')->label('Kode pos')->maxLength(10),
                TextInput::make('village_name')->label('Desa/Kelurahan')->maxLength(100),
                TextInput::make('district_name')->label('Kecamatan')->maxLength(100),
                TextInput::make('regency_name')->label('Kabupaten/Kota')->maxLength(120),
                TextInput::make('province_name')->label('Provinsi')->maxLength(120),
                Select::make('record_status')->label('Status')->options(['active' => 'Aktif', 'inactive' => 'Nonaktif'])->default('active')->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('kk_number_masked')->label('Nomor KK'),
            TextColumn::make('household_head')->label('Kepala keluarga')->getStateUsing(fn (FamilyCard $record): string => $record->householdHead->first()?->full_name ?? 'Belum ditentukan'),
            TextColumn::make('neighborhood.code')->label('RT/RW')->placeholder('—'),
            TextColumn::make('residents_count')->label('Anggota'),
            TextColumn::make('record_status')->label('Status')->badge(),
        ])->filters([
            TrashedFilter::make(),
            Filter::make('kk_number_lookup')
                ->label('Cari nomor KK')
                ->schema([TextInput::make('kk_number')->label('Nomor KK')->tel()->maxLength(16)])
                ->query(function (Builder $query, array $data): Builder {
                    $number = preg_replace('/\D+/', '', (string) ($data['kk_number'] ?? '')) ?? '';
                    if ($number === '') {
                        return $query;
                    }
                    if (! preg_match('/^\d{16}$/', $number)) {
                        return $query->whereRaw('1 = 0');
                    }
                    return $query->where('kk_number_hash', FamilyCard::hashKkNumber($number));
                }),
            SelectFilter::make('record_status')->options(['active' => 'Aktif', 'inactive' => 'Nonaktif']),
        ])->recordActions([EditAction::make(), RestoreAction::make(), DeleteAction::make()->visible(fn ($record): bool => ! $record->trashed())])->defaultSort('created_at', 'desc')->paginated([10, 25, 50, 100]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class])
            ->with(['neighborhood:id,code', 'householdHead:id,family_card_id,full_name,is_household_head'])
            ->withCount('residents');
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFamilyCards::route('/'),
            'create' => CreateFamilyCard::route('/create'),
            'edit' => EditFamilyCard::route('/{record}/edit'),
        ];
    }
}
