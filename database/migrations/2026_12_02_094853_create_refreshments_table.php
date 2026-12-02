
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refreshments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('child_id')
                  ->unique()
                  ->constrained('children')
                  ->cascadeOnDelete();

            $table->boolean('is_given')->default(false);

            $table->timestamp('distributed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refreshments');
    }
};
