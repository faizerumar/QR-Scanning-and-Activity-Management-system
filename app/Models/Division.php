<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    protected $fillable = [
        'division_number',
        'division_name',
    ];

    public function children(): HasMany
    {
        return $this->hasMany(Child::class);
    }
}
