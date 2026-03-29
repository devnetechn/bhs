<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->string('recipient_phone');
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('message');
            $table->enum('type', [
                'appointment_reminder',
                'appointment_confirmation',
                'immunization_reminder',
                'prenatal_reminder',
                'general',
                'booking_request',
            ]);
            $table->enum('direction', ['outbound', 'inbound'])->default('outbound');
            $table->enum('status', [
                'pending',
                'sent',
                'delivered',
                'failed',
                'received',
            ])->default('pending');
            $table->string('provider')->nullable();
            $table->string('provider_message_id')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
    }
};
