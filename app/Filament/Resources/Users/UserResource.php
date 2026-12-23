<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Closure;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Resources\Resource;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $recordTitleAttribute = 'name';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Pengguna';
    protected static ?string $pluralModelLabel = 'Pengguna sistem';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Akun pengguna')->columns(2)->schema([
                TextInput::make('name')->label('Nama')->required()->maxLength(120),
                TextInput::make('email')->label('Email')->email()->required()->maxLength(255)->rules([fn (?User $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                    $query = User::query()->whereRaw('LOWER(email) = ?', [mb_strtolower(trim((string) $value))]);
                    if ($record) {
                        $query->where($record->getQualifiedKeyName(), '<>', $record->getKey());
                    }
                    if ($query->exists()) {
                        $fail('Alamat email sudah digunakan.');
                    }
                }]),
                TextInput::make('password')->label('Kata sandi')->password()->revealable()->minLength(14)->required(fn (string $operation): bool => $operation === 'create')->dehydrated(fn (?string $state): bool => filled($state)),
                Select::make('role')->label('Peran')->options([
                    'super_admin' => 'Super Admin',
                    'village_head' => 'Kepala Desa',
                    'administrator' => 'Administrator',
                    'operator' => 'Operator',
                    'viewer' => 'Pembaca',
                ])->required()->default('operator'),
                Toggle::make('is_active')->label('Akun aktif')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama')->searchable()->sortable(),
            TextColumn::make('email')->label('Email')->searchable(),
            TextColumn::make('role')->label('Peran')->badge(),
            TextColumn::make('is_active')->label('Aktif')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Ya' : 'Tidak')->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            TextColumn::make('last_login_at')->label('Login terakhir')->dateTime('d M Y H:i')->placeholder('Belum pernah'),
        ])->recordActions([EditAction::make()])->defaultSort('name')->paginated([10, 25, 50]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
