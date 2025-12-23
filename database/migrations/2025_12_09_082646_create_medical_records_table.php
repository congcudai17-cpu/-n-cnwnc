<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')
                ->constrained('appointments')
                ->onDelete('cascade');

            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->text('diagnosis')->nullable();      // Chuẩn đoán
            $table->text('notes')->nullable();          // Ghi chú bác sĩ
            $table->text('prescription')->nullable();   // Đơn thuốc
            $table->string('attachment')->nullable();   // File đính kèm
            $table->date('follow_up_date')->nullable(); // Ngày tái khám

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
