<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('expedientes', 'fecha_creacion')) {
            Schema::table('expedientes', function (Blueprint $table) {
                $table->date('fecha_creacion')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('expedientes', 'fecha_creacion')) {
            Schema::table('expedientes', function (Blueprint $table) {
                $table->dropColumn('fecha_creacion');
            });
        }
    }
};
