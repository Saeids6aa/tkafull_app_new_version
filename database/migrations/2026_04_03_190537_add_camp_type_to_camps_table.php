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
        Schema::table('camps', function (Blueprint $table) {
            $table->enum('type', [
                'tents',          // خيام
                'shader',     // شوادر
                'shelter_center', // مركز ايواء (مدرسة)
                'zingo',          // زينجو
                'other'           // اخرى
            ])->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('camps', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
