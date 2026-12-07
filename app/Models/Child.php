<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Child extends Model
{
    protected $fillable = [
        'division_id',
        'child_number',
        'child_name',
        'qr_code',
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class);
    }

    public function refreshment(): HasOne
    {
        return $this->hasOne(Refreshment::class);
    }

    public function lunch(): HasOne
    {
        return $this->hasOne(Lunch::class);
    }

    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class)
            ->orderBy('guardian_number');
    }
}
