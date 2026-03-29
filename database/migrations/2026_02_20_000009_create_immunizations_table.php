<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('immunizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('administered_by')->constrained('users')->cascadeOnDelete();
            $table->string('vaccine_name');
            $table->string('dose_number');
            $table->date('date_administered');
            $table->date('next_dose_due')->nullable();
            $table->string('lot_number')->nullable();
            $table->string('site')->nullable();
            $table->text('adverse_reactions')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('immunizations');
    }
};
