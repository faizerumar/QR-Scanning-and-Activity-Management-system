<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $table = 'attendance';

    protected $fillable = [
        'child_id',
        'is_present',
        'marked_at',
        'guardian_is_present',
        'guardian_marked_at',
    ];

    protected $casts = [
        'is_present' => 'boolean',
        'marked_at' => 'datetime',
        'guardian_is_present' => 'boolean',
        'guardian_marked_at' => 'datetime',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
