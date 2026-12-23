<?php

namespace App\Filament\Resources\SurveyRecords;

use App\Filament\Resources\SurveyRecords\Pages\CreateSurveyRecord;
use App\Filament\Resources\SurveyRecords\Pages\EditSurveyRecord;
use App\Filament\Resources\SurveyRecords\Pages\ListSurveyRecords;
use App\Models\FamilyCard;
use App\Models\SurveyRecord;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SurveyRecordResource extends Resource
{
    protected static ?string $model = SurveyRecord::class;
    protected static ?string $recordTitleAttribute = 'survey_type';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static string|\UnitEnum|null $navigationGroup = 'Survei';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Data survei';
    protected static ?string $pluralModelLabel = 'Data survei';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi survei')->columns(2)->schema([
                Select::make('survey_type')->label('Jenis survei')->options(['individual' => 'Individu', 'household' => 'Rumah tangga', 'other' => 'Lainnya'])->required(),
                DatePicker::make('surveyed_at')->label('Tanggal survei')->native(false)->displayFormat('d/m/Y'),
                Select::make('resident_id')->label('Penduduk')->relationship('resident', 'full_name')->searchable()->nullable()->live(),
                Select::make('family_card_id')->label('Kartu keluarga')->searchable()->getSearchResultsUsing(fn (string $search): array => self::familyCardSearchResults($search))->getOptionLabelUsing(fn ($value): ?string => FamilyCard::query()->find($value)?->kk_number_masked)->nullable()->live(),
                TextInput::make('enumerator_name')->label('Nama enumerator')->maxLength(120),
                Toggle::make('needs_review')->label('Perlu ditinjau')->default(false),
                TextInput::make('review_note')->label('Catatan pemeriksaan')->maxLength(500)->columnSpanFull(),
                KeyValue::make('payload')->label('Jawaban survei')->keyLabel('Kolom')->valueLabel('Nilai')->addable()->deletable()->columnSpanFull()->helperText('Jawaban dienkripsi saat disimpan.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('survey_type')->label('Jenis')->badge(),
            TextColumn::make('surveyed_at')->label('Tanggal')->date('d M Y')->sortable(),
            TextColumn::make('resident.full_name')->label('Penduduk')->placeholder('—')->searchable(),
            TextColumn::make('familyCard.kk_number_masked')->label('No. KK')->placeholder('—'),
            TextColumn::make('enumerator_name')->label('Enumerator')->toggleable(),
            IconColumn::make('needs_review')->label('Perlu ditinjau')->boolean(),
        ])->filters([
            TrashedFilter::make(),
            SelectFilter::make('survey_type')->options(['individual' => 'Individu', 'household' => 'Rumah tangga', 'other' => 'Lainnya']),
            SelectFilter::make('needs_review')->label('Status review')->options([1 => 'Perlu ditinjau', 0 => 'Sudah ditinjau']),
        ])->recordActions([EditAction::make(), RestoreAction::make(), DeleteAction::make()->visible(fn ($record): bool => ! $record->trashed())])->defaultSort('surveyed_at', 'desc')->paginated([10, 25, 50]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class])
            ->with([
                'resident:id,full_name',
                'familyCard:id,kk_number_encrypted,kk_number_hash',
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
            'index' => ListSurveyRecords::route('/'),
            'create' => CreateSurveyRecord::route('/create'),
            'edit' => EditSurveyRecord::route('/{record}/edit'),
        ];
    }
}
