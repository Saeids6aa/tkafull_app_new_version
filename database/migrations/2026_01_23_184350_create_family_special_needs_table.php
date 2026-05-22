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
        Schema::create('family_special_needs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('family_id');

            $table->enum('type', [
                'disability',
                'chronic_disease',
                'elderly',
                'infant',
            ]);

            $table->timestamps();

            $table->foreign('family_id')
                ->references('id')
                ->on('families')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_special_needs');
    }
};
