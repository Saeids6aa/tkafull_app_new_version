<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("
            ALTER TABLE admins
            MODIFY role ENUM('super_admin','doner','field_staff','camp_manager')
        ");
    }

    public function down()
    {
        DB::statement("
            ALTER TABLE admins
            MODIFY role ENUM('super_admin','doner','field_staff')
        ");
    }
};
