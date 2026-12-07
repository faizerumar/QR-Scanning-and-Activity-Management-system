<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guardian extends Model
{
    protected $table = 'child_guardians';

    protected $fillable = [
        'child_id',
        'guardian_number',

        'attendance_is_present',
        'attendance_marked_at',

        'refreshment_is_given',
        'refreshment_given_at',

        'lunch_is_given',
        'lunch_given_at',
    ];

    protected function casts(): array
    {
        return [
            'attendance_is_present' => 'boolean',
            'attendance_marked_at' => 'datetime',

            'refreshment_is_given' => 'boolean',
            'refreshment_given_at' => 'datetime',

            'lunch_is_given' => 'boolean',
            'lunch_given_at' => 'datetime',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
