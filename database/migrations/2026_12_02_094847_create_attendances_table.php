
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->boolean('guardian_is_present')
                ->default(false)
                ->after('is_present');

            $table->timestamp('guardian_marked_at')
                ->nullable()
                ->after('marked_at');
        });
    }

    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->dropColumn([
                'guardian_is_present',
                'guardian_marked_at',
            ]);
        });
    }
};
