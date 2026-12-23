<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use RuntimeException;

class FamilyCard extends Model
{
    use SoftDeletes;

    protected $hidden = [
        'kk_number_encrypted', 'kk_number_hash', 'household_head_nik_hash', 'address_encrypted',
    ];

    protected $fillable = [
        'kk_number', 'neighborhood_id', 'address', 'postal_code',
        'village_name', 'district_name', 'regency_name', 'province_name',
        'record_status', 'legacy_source_id', 'household_head_nik_hash',
    ];

    public function getKkNumberAttribute(): ?string
    {
        $encrypted = $this->attributes['kk_number_encrypted'] ?? null;

        if (! is_string($encrypted) || $encrypted === '') {
            return null;
        }

        return Crypt::decryptString($encrypted);
    }

    public function setKkNumberAttribute(?string $value): void
    {
        $number = trim((string) $value);

        if ($number === '') {
            $this->attributes['kk_number_encrypted'] = null;
            $this->attributes['kk_number_hash'] = null;
            return;
        }

        if (! preg_match('/^\d{16}$/', $number)) {
            throw new RuntimeException('KK number must contain exactly 16 digits.');
        }

        $hash = self::hashKkNumber($number);
        if ($this->exists && $this->kk_number === $number) {
            $this->attributes['kk_number_hash'] = $hash;
            return;
        }

        $this->attributes['kk_number_encrypted'] = Crypt::encryptString($number);
        $this->attributes['kk_number_hash'] = $hash;
    }


    public function getAddressAttribute(): ?string
    {
        $encrypted = $this->attributes['address_encrypted'] ?? null;

        return is_string($encrypted) && $encrypted !== '' ? Crypt::decryptString($encrypted) : null;
    }

    public function setAddressAttribute(?string $value): void
    {
        $address = trim((string) $value);
        $this->attributes['address_encrypted'] = $address === '' ? null : Crypt::encryptString($address);
    }

    public function getKkNumberMaskedAttribute(): string
    {
        $number = $this->kk_number;

        return $number ? '••••••••••••'.substr($number, -4) : '—';
    }

    public static function hashKkNumber(string $number): string
    {
        $number = trim($number);
        $key = (string) config('community.kk_hash_key');

        if (! preg_match('/^\d{16}$/', $number)) {
            throw new RuntimeException('KK number must contain exactly 16 digits.');
        }

        if ($key === '') {
            throw new RuntimeException('KK_HASH_KEY must be configured before storing family-card identifiers.');
        }

        return hash_hmac('sha256', $number, $key);
    }

    public function neighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }

    public function surveys(): HasMany
    {
        return $this->hasMany(SurveyRecord::class);
    }

    public function householdHead(): HasMany
    {
        return $this->residents()->where('is_household_head', true);
    }
}
