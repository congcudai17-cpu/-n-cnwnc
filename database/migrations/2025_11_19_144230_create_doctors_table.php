<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    // Nếu lỡ có bảng doctors rồi thì xóa trước
    Schema::dropIfExists('doctors');

    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->foreignId('department_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->string('position')->nullable();
        $table->string('avatar')->nullable();
        $table->string('clinic_name')->nullable();
        $table->string('speciality')->nullable();
        $table->tinyInteger('experience_years')->unsigned()->default(1);
        $table->decimal('rating', 2, 1)->default(4.5);
        $table->text('description')->nullable();
        $table->string('work_days')->nullable();
        $table->string('work_time')->nullable();
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
