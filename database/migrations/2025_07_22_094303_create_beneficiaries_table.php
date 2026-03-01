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
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("national_number")->unique();
            $table->string("id_photo")->nullable();
            $table->string("phone")->unique();
            $table->string("address")->nullable();
            $table->foreignId("area_id")->constrained('areas')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum("status", ["active", "inactive"])->default("inactive");
            $table->date("date_of_birth")->nullable();
            $table->string("password");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
