<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Neighborhood extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'rt_number', 'rw_number', 'leader_name', 'phone', 'address', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function familyCards(): HasMany
    {
        return $this->hasMany(FamilyCard::class);
    }
}
