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
        Schema::create('family_distributions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('family_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('campaign_id')->nullable();

            $table->integer('quantity')->default(1);

            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            // علاقات (اختياري حالياً)
            $table->foreign('family_id')->references('id')->on('families')->cascadeOnDelete();
            $table->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
            $table->foreign('campaign_id')->references('id')->on('campaigns')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_distributions');
    }
};
