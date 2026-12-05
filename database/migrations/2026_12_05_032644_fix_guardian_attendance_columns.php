<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {

            if (!Schema::hasColumn('attendance', 'guardian_is_present')) {
                $table->boolean('guardian_is_present')
                    ->default(false);
            }

            if (!Schema::hasColumn('attendance', 'guardian_marked_at')) {
                $table->timestamp('guardian_marked_at')
                    ->nullable();
            }

        });
    }

    public function down(): void
    {
        // Intentionally leave existing attendance data untouched.
    }
};
