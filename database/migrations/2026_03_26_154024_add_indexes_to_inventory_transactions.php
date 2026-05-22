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
        Schema::table('inventory_transactions', function (Blueprint $table) {
            Schema::table('inventory_transactions', function (Blueprint $table) {

                // 🔥 أهم الأعمدة
                $table->index('item_id');
                $table->index('giving_id');
                $table->index('reference_id');
                $table->index('admin_id');

                // 🔥 مهم للفلترة
                $table->index('type');
                $table->index('created_at');
            });

            Schema::table('givings', function (Blueprint $table) {
                $table->index('doner_id');
            });

            Schema::table('items', function (Blueprint $table) {
                $table->index('category_id');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('inventory_transactions', function (Blueprint $table) {

            $table->dropIndex(['item_id']);
            $table->dropIndex(['giving_id']);
            $table->dropIndex(['reference_id']);
            $table->dropIndex(['admin_id']);
            $table->dropIndex(['type']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('givings', function (Blueprint $table) {
            $table->dropIndex(['doner_id']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
        });
    }
};
