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
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->unique();
            $table->bigInteger('id_number')->unique();
            $table->integer('family_member')->nullable()->comment('عدد افراد العائلة');
            $table->string('previous_address')->nullable();
            $table->string('current_address')->nullable();
            $table->enum('housing_type', ['tent', 'apartment', 'barracks', 'farm_room','other'])->nullable();
            $table->enum('housing_status', ['good', 'medium', 'poor', 'uninhabitable'])->nullable();
            $table->enum('humanitarian_status', [
                'displaced',
                'partially_damaged',
                'fully_damaged',
                'martyrs_family',
                'lost_breadwinner'
            ]);
            $table->enum('need_level', ['high', 'medium', 'low']);
            $table->boolean('has_income')->default(false);
            $table->text('notes')->nullable();
            $table->index('camp_id');
            $table->index('need_level');
            $table->index('has_income');
            $table->index('humanitarian_status');
            $table->index('status');


            $table->integer('displacement_count')->default(0);
            $table->unsignedBigInteger('camp_id');
            $table->foreign('camp_id')->references('id')->on('camps')->onDelete('cascade');
            $table->decimal('income_amount', 10, 2)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });

        Schema::create('family_wives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('family_id');
            $table->string('name');
            $table->bigInteger('id_number')->nullable();
            $table->date('birth_date')->nullable();
            $table->foreign('family_id')->references('id')->on('families')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('family_childrens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('family_id');
            $table->string('name');
            $table->bigInteger('id_number')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->foreign('family_id')->references('id')->on('families')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('family_extra_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('family_id');
            $table->string('name');
            $table->bigInteger('id_number')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('reason')->nullable();
            $table->foreign('family_id')->references('id')->on('families')->onDelete('cascade');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_extra_members');
        Schema::dropIfExists('family_childrens');
        Schema::dropIfExists('family_wives');
        Schema::dropIfExists('families');
    }
};
