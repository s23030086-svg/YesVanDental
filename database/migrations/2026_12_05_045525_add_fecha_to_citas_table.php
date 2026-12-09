<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('citas', 'fecha')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->date('fecha')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('citas', 'fecha')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dropColumn('fecha');
            });
        }
    }
};
