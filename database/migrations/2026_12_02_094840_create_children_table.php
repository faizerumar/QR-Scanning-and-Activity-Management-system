
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();

            $table->foreignId('division_id')
                  ->constrained('divisions')
                  ->cascadeOnDelete();

            $table->unsignedTinyInteger('child_number');

            $table->string('child_name')->nullable();

            $table->string('qr_code', 50)->unique();

            $table->timestamps();

            $table->unique(
                ['division_id', 'child_number'],
                'unique_division_child'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
