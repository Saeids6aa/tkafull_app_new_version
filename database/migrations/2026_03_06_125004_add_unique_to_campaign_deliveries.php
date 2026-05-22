<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('campaign_deliveries', function (Blueprint $table) {
            $table->unique(['campaign_id', 'family_id']);
        });
    }

    public function down()
    {
        Schema::table('campaign_deliveries', function (Blueprint $table) {
            $table->dropUnique(['campaign_id', 'family_id']);
        });
    }
};
