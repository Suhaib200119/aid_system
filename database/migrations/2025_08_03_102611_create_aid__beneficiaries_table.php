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
        Schema::create('aid__beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId("aid_id")->constrained("aids")->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId("beneficiary_id")->constrained("beneficiaries")->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum("aid_status",["مستلم","غير مستلم","مرفوض"])->default("غير مستلم");
            $table->string("rejection_reason")->nullable();
            $table->date("received_date")->nullable();
            $table->string("delivery_location")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aid__beneficiaries');
    }
};
