<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Nếu bảng đã tồn tại → KHÔNG tạo lại → Tránh lỗi "table already exists"
        if (Schema::hasTable('appointments')) {
            return;
        }

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Bác sĩ liên kết
            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->onDelete('cascade');

            // User đặt lịch
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Thông tin bệnh nhân
            $table->string('patient_name');
            $table->string('patient_phone', 20);
            $table->string('patient_email')->nullable();

            // Thời gian khám
            $table->date('appointment_date');
            $table->time('appointment_time');

            // Ghi chú
            $table->text('note')->nullable();

            // Trạng thái
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
