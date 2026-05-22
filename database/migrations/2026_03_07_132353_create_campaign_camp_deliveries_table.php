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
   Schema::create('campaign_camp_deliveries', function (Blueprint $table) {

    $table->id();

    $table->foreignId('campaign_id')->constrained();

    $table->foreignId('camp_id')->constrained();

    $table->integer('quantity');

    $table->foreignId('delivered_by')->constrained('admins');

    $table->foreignId('received_by')->constrained('admins');

    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_camp_deliveries');
    }
};
