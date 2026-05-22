<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::statement("ALTER TABLE families
        MODIFY humanitarian_status
        ENUM(
            'displaced',
            'partially_damaged',
            'fully_damaged',
            'martyrs_family',
            'lost_breadwinner',
            'other'
        ) NULL");

        DB::statement("ALTER TABLE families
        MODIFY need_level
        ENUM('high','medium','low') NULL");

        DB::statement("ALTER TABLE families
        MODIFY family_member INT NULL");
    }
};
