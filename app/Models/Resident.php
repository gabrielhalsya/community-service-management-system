<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;

class Resident extends Model
{
    use SoftDeletes;

    protected $hidden = [
        'nik_encrypted', 'nik_hash', 'passport_number_encrypted', 'kitap_number_encrypted',
    ];

    protected $fillable = [
        'family_card_id', 'nik', 'full_name', 'gender', 'birth_place', 'birth_date',
        'religion', 'education', 'occupation', 'blood_type', 'marital_status',
        'marriage_date', 'family_relationship', 'nationality', 'passport_number',
        'kitap_number', 'father_name', 'mother_name', 'child_order',
        'ethnicity', 'is_household_head', 'record_status', 'legacy_source_id',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'marriage_date' => 'date',
            'is_household_head' => 'boolean',
        ];
    }

    public function getNikAttribute(): ?string
    {
        $encrypted = $this->attributes['nik_encrypted'] ?? null;

        if (! is_string($encrypted) || $encrypted === '') {
            return null;
        }

        return Crypt::decryptString($encrypted);
    }

    public function setNikAttribute(?string $value): void
    {
        $nik = trim((string) $value);

        if ($nik === '') {
            $this->attributes['nik_encrypted'] = null;
            $this->attributes['nik_hash'] = null;
            return;
        }

        if (! preg_match('/^\d{16}$/', $nik)) {
            throw new RuntimeException('NIK must contain exactly 16 digits.');
        }

        $hash = self::hashNik($nik);
        if ($this->exists && $this->nik === $nik) {
            $this->attributes['nik_hash'] = $hash;
            return;
        }

        $this->attributes['nik_encrypted'] = Crypt::encryptString($nik);
        $this->attributes['nik_hash'] = $hash;
    }


    public function getPassportNumberAttribute(): ?string
    {
        $encrypted = $this->attributes['passport_number_encrypted'] ?? null;

        return is_string($encrypted) && $encrypted !== '' ? Crypt::decryptString($encrypted) : null;
    }

    public function setPassportNumberAttribute(?string $value): void
    {
        $number = trim((string) $value);
        $this->attributes['passport_number_encrypted'] = $number === '' ? null : Crypt::encryptString($number);
    }

    public function getKitapNumberAttribute(): ?string
    {
        $encrypted = $this->attributes['kitap_number_encrypted'] ?? null;

        return is_string($encrypted) && $encrypted !== '' ? Crypt::decryptString($encrypted) : null;
    }

    public function setKitapNumberAttribute(?string $value): void
    {
        $number = trim((string) $value);
        $this->attributes['kitap_number_encrypted'] = $number === '' ? null : Crypt::encryptString($number);
    }

    public function getNikMaskedAttribute(): string
    {
        $nik = $this->nik;

        return $nik ? '••••••••••••'.substr($nik, -4) : '—';
    }

    public static function hashNik(string $nik): string
    {
        $key = (string) config('community.nik_hash_key');

        if ($key === '') {
            throw new RuntimeException('NIK_HASH_KEY must be configured before storing resident identifiers.');
        }

        if (! preg_match('/^\d{16}$/', $nik)) {
            throw new RuntimeException('NIK must contain exactly 16 digits.');
        }

        return hash_hmac('sha256', $nik, $key);
    }

    public function scopeWhereNik(Builder $query, string $nik): Builder
    {
        return $query->where('nik_hash', self::hashNik($nik));
    }

    public function familyCard(): BelongsTo
    {
        return $this->belongsTo(FamilyCard::class);
    }

    public function surveys(): HasMany
    {
        return $this->hasMany(SurveyRecord::class);
    }
}
