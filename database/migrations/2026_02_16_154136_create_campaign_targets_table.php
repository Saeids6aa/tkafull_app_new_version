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
        Schema::create('campaign_targets', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('campaign_id');

            /*
        |--------------------------------------------------------------------------
        | Targeting Rule Engine Structure
        |--------------------------------------------------------------------------
        */

            // اسم الحقل في جدول الأسر
            // مثال: camp_id, need_level, has_income, humanitarian_status, age, gender
            $table->string('field');

            $table->string('operator')->default('=');
            $table->string('value')->nullable();

            $table->string('value_to')->nullable();

            $table->string('boolean')->default('AND');

            $table->timestamps();

            $table->foreign('campaign_id')
                ->references('id')
                ->on('campaigns')
                ->onDelete('cascade');

            $table->index(['campaign_id']);
            $table->index(['field']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_targets');
    }
};
