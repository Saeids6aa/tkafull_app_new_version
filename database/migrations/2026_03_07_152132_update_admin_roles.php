<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
ALTER TABLE admins
MODIFY role ENUM(
'super_admin',
'warehouse_manager',
'camp_manager',
'field_staff',
'doner'
)
");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
