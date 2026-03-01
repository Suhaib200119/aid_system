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
        Schema::create('beneficiary_families', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->enum("relationship",[
                "ابن",
                "ابنة",
                "زوجة",
                "أب",
                "أم",
                "أخرى"
            ]);
            $table->string("national_number")->unique();
            $table->date("date_of_birth")->nullable();
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiary_families');
    }
};
