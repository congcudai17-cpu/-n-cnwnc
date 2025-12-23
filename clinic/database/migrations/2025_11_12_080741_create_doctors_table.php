<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('avatar')->nullable();

            // liên kết chuyên khoa
            $table->unsignedBigInteger('department_id');

            // các cột thêm cho giao diện đẹp
            $table->string('clinic_name')->nullable();
            $table->string('speciality')->nullable();
            $table->integer('experience_years')->default(1);
            $table->float('rating')->default(4.5);

            $table->text('description')->nullable();

            $table->string('work_days')->nullable();   // vd: "Thứ 2 – Thứ 6"
            $table->string('work_time')->nullable();   // vd: "08:00–11:30, 14:00–17:00"

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
