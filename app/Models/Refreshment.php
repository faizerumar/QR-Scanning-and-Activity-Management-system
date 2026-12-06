<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refreshment extends Model
{
    protected $fillable = [
        'child_id',
        'is_given',
        'distributed_at',
        'guardian_is_given',
        'guardian_distributed_at',
    ];

    protected $casts = [
        'is_given' => 'boolean',
        'distributed_at' => 'datetime',
        'guardian_is_given' => 'boolean',
        'guardian_distributed_at' => 'datetime',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
