<?php

namespace App\Filament\Resources\Residents;

use App\Filament\Resources\Residents\Pages\CreateResident;
use App\Filament\Resources\Residents\Pages\EditResident;
use App\Filament\Resources\Residents\Pages\ListResidents;
use App\Models\FamilyCard;
use App\Models\Resident;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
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

class ResidentResource extends Resource
{
    protected static ?string $model = Resident::class;
    protected static ?string $recordTitleAttribute = 'full_name';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';
    protected static string|\UnitEnum|null $navigationGroup = 'Data Kependudukan';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Penduduk';
    protected static ?string $pluralModelLabel = 'Data Penduduk';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Penduduk')->columns(2)->schema([
                TextInput::make('full_name')->label('Nama lengkap')->required()->maxLength(160),
                TextInput::make('nik')->label('NIK')->tel()->maxLength(16)->regex('/^\\d{16}$/')->required()->rules([fn (?Resident $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                    $nik = trim((string) $value);
                    if (! preg_match('/^\d{16}$/', $nik)) {
                        return;
                    }
                    $query = Resident::withTrashed()->where('nik_hash', Resident::hashNik($nik));
                    if ($record) {
                        $query->where($record->getQualifiedKeyName(), '<>', $record->getKey());
                    }
                    if ($query->exists()) {
                        $fail('NIK sudah terdaftar.');
                    }
                }])->helperText('NIK dienkripsi sebelum disimpan; tabel hanya menampilkan empat digit terakhir.'),
                Select::make('family_card_id')->label('Nomor KK')->searchable()->getSearchResultsUsing(fn (string $search): array => self::familyCardSearchResults($search))->getOptionLabelUsing(fn ($value): ?string => FamilyCard::query()->find($value)?->kk_number_masked)->nullable(),
                Select::make('gender')->label('Jenis kelamin')->options(['male' => 'Laki-laki', 'female' => 'Perempuan', 'other' => 'Lainnya'])->nullable(),
                TextInput::make('birth_place')->label('Tempat lahir')->maxLength(120),
                DatePicker::make('birth_date')->label('Tanggal lahir')->native(false)->displayFormat('d/m/Y')->maxDate(now()),
                Select::make('religion')->label('Agama')->options(['Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Buddha' => 'Buddha', 'Konghucu' => 'Konghucu', 'Lainnya' => 'Lainnya'])->searchable()->nullable(),
                TextInput::make('ethnicity')->label('Suku')->maxLength(80),
            ]),
            Section::make('Administrasi dan Keluarga')->columns(2)->schema([
                TextInput::make('family_relationship')->label('Hubungan dalam keluarga')->maxLength(60),
                Select::make('marital_status')->label('Status perkawinan')->options(['single' => 'Belum Kawin', 'married' => 'Kawin', 'divorced' => 'Cerai Hidup', 'widowed' => 'Cerai Mati'])->nullable(),
                DatePicker::make('marriage_date')->label('Tanggal perkawinan')->native(false)->displayFormat('d/m/Y'),
                TextInput::make('education')->label('Pendidikan')->maxLength(100),
                TextInput::make('occupation')->label('Pekerjaan')->maxLength(120),
                TextInput::make('blood_type')->label('Golongan darah')->maxLength(4),
                TextInput::make('nationality')->label('Kewarganegaraan')->default('WNI')->maxLength(80),
                TextInput::make('passport_number')->label('Nomor paspor')->maxLength(40),
                TextInput::make('kitap_number')->label('Nomor KITAP')->maxLength(40),
                TextInput::make('father_name')->label('Nama ayah')->maxLength(160),
                TextInput::make('mother_name')->label('Nama ibu')->maxLength(160),
                TextInput::make('child_order')->label('Anak ke-')->numeric()->minValue(1)->maxValue(99),
                Toggle::make('is_household_head')->label('Kepala keluarga')->default(false),
                Select::make('record_status')->label('Status data')->options(['active' => 'Aktif', 'moved' => 'Pindah', 'deceased' => 'Meninggal', 'inactive' => 'Nonaktif'])->default('active')->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Nama')->searchable()->sortable()->weight('medium'),
                TextColumn::make('nik_masked')->label('NIK')->toggleable(),
                TextColumn::make('gender')->label('Jenis kelamin')->badge()->formatStateUsing(fn (?string $state): string => match ($state) {'male' => 'Laki-laki', 'female' => 'Perempuan', 'other' => 'Lainnya', default => '—'}),
                TextColumn::make('familyCard.kk_number_masked')->label('No. KK')->placeholder('Belum terhubung'),
                TextColumn::make('neighborhood')->label('RT/RW')->getStateUsing(fn (Resident $record): ?string => $record->familyCard?->neighborhood?->code)->toggleable(),
                TextColumn::make('record_status')->label('Status')->badge(),
                TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('gender')->label('Jenis kelamin')->options(['male' => 'Laki-laki', 'female' => 'Perempuan', 'other' => 'Lainnya']),
                SelectFilter::make('record_status')->label('Status')->options(['active' => 'Aktif', 'moved' => 'Pindah', 'deceased' => 'Meninggal', 'inactive' => 'Nonaktif']),
            ])
            ->recordActions([EditAction::make(), RestoreAction::make(), DeleteAction::make()->visible(fn ($record): bool => ! $record->trashed())])
            ->defaultSort('full_name')
            ->paginated([10, 25, 50, 100]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class])
            ->with([
                'familyCard:id,kk_number_encrypted,kk_number_hash,neighborhood_id',
                'familyCard.neighborhood:id,code',
            ]);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    private static function familyCardSearchResults(string $search): array
    {
        $number = preg_replace('/\D+/', '', $search) ?? '';

        if (! preg_match('/^\d{16}$/', $number)) {
            return [];
        }

        $record = FamilyCard::query()->where('kk_number_hash', FamilyCard::hashKkNumber($number))->first();

        return $record ? [$record->getKey() => $record->kk_number_masked] : [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResidents::route('/'),
            'create' => CreateResident::route('/create'),
            'edit' => EditResident::route('/{record}/edit'),
        ];
    }
}
