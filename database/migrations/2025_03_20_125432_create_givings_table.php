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
        Schema::create('givings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('doner_id')->nullable();

            $table->integer('quantity'); // المتبقي
            $table->integer('original_quantity'); // الأصلي

            $table->boolean('isDelete')->default(0);

            $table->timestamps();
            $table->text('notes')->nullable();

            $table->foreign('item_id')->references('id')->on('items');
            $table->index('item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('givings');
    }
};
