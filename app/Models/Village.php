<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Village extends Model
{
    protected $fillable = [
        'name',
        'code',
        'sequence_number',
        'district',
        'regency',
        'province'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Village $village) {
            // Otomatis set nomor urut desa jika belum diisi
            if (empty($village->sequence_number)) {
                $max = static::max('sequence_number');
                $village->sequence_number = (int) ($max ?? 0) + 1;
            }
        });
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class);
    }

    // Relasi ke model Family
    public function families()
    {
        return $this->hasManyThrough(Family::class, Building::class);
    }
}
