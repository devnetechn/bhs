<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maternal_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->date('last_menstrual_period')->nullable();
            $table->date('expected_delivery_date')->nullable();
            $table->integer('gravida')->default(0);
            $table->integer('para')->default(0);
            $table->integer('abortion')->default(0);
            $table->enum('status', [
                'prenatal',
                'postnatal',
                'delivered',
                'miscarriage',
            ])->default('prenatal');
            $table->date('delivery_date')->nullable();
            $table->string('delivery_type')->nullable();
            $table->text('complications')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maternal_records');
    }
};
