<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refreshments', function (Blueprint $table) {
            if (!Schema::hasColumn('refreshments', 'guardian_is_given')) {
                $table->boolean('guardian_is_given')->default(false);
            }

            if (!Schema::hasColumn('refreshments', 'guardian_distributed_at')) {
                $table->timestamp('guardian_distributed_at')->nullable();
            }
        });

        Schema::table('lunches', function (Blueprint $table) {
            if (!Schema::hasColumn('lunches', 'guardian_is_given')) {
                $table->boolean('guardian_is_given')->default(false);
            }

            if (!Schema::hasColumn('lunches', 'guardian_distributed_at')) {
                $table->timestamp('guardian_distributed_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('refreshments', function (Blueprint $table) {
            if (Schema::hasColumn('refreshments', 'guardian_distributed_at')) {
                $table->dropColumn('guardian_distributed_at');
            }
            if (Schema::hasColumn('refreshments', 'guardian_is_given')) {
                $table->dropColumn('guardian_is_given');
            }
        });

        Schema::table('lunches', function (Blueprint $table) {
            if (Schema::hasColumn('lunches', 'guardian_distributed_at')) {
                $table->dropColumn('guardian_distributed_at');
            }
            if (Schema::hasColumn('lunches', 'guardian_is_given')) {
                $table->dropColumn('guardian_is_given');
            }
        });
    }
};
