<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('prestamos', 'observacion')) {
            Schema::table('prestamos', function (Blueprint $table) {
                $table->text('observacion')->nullable()->after('estado');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('prestamos', 'observacion')) {
            Schema::table('prestamos', function (Blueprint $table) {
                $table->dropColumn('observacion');
            });
        }
    }
};