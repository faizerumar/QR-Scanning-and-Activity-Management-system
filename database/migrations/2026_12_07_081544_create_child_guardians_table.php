
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_guardians', function (Blueprint $table) {
            $table->id();

            $table->foreignId('child_id')
                ->constrained('children')
                ->cascadeOnDelete();

            $table->unsignedInteger('guardian_number');

            // Guardian attendance
            $table->boolean('attendance_is_present')->default(false);
            $table->timestamp('attendance_marked_at')->nullable();

            // Guardian refreshments
            $table->boolean('refreshment_is_given')->default(false);
            $table->timestamp('refreshment_given_at')->nullable();

            // Guardian lunch
            $table->boolean('lunch_is_given')->default(false);
            $table->timestamp('lunch_given_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['child_id', 'guardian_number'],
                'child_guardians_child_number_unique'
            );
        });

        /*
         * Preserve existing guardian activity records.
         *
         * Each child receives Guardian 1. Any existing guardian
         * activity statuses are copied into that guardian's record.
         */
        DB::table('children')
            ->orderBy('id')
            ->chunk(100, function ($children) {
                foreach ($children as $child) {
                    $attendance = DB::table('attendance')
                        ->where('child_id', $child->id)
                        ->first();

                    $refreshment = DB::table('refreshments')
                        ->where('child_id', $child->id)
                        ->first();

                    $lunch = DB::table('lunches')
                        ->where('child_id', $child->id)
                        ->first();

                    DB::table('child_guardians')->insert([
                        'child_id' => $child->id,
                        'guardian_number' => 1,

                        'attendance_is_present' =>
                            (bool) ($attendance->guardian_is_present ?? false),

                        'attendance_marked_at' =>
                            $attendance->guardian_marked_at ?? null,

                        'refreshment_is_given' =>
                            (bool) ($refreshment->guardian_is_given ?? false),

                        'refreshment_given_at' =>
                            $refreshment->guardian_distributed_at ?? null,

                        'lunch_is_given' =>
                            (bool) ($lunch->guardian_is_given ?? false),

                        'lunch_given_at' =>
                            $lunch->guardian_distributed_at ?? null,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_guardians');
    }
};
