<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration{ public function up(){ Schema::create('appointments',function(Blueprint \){
 \->id(); \->foreignId('patient_id')->constrained('users'); \->foreignId('doctor_id')->constrained('doctors'); \->foreignId('specialty_id')->constrained('specialties'); \->foreignId('service_id')->nullable()->constrained('services'); \->foreignId('clinic_room_id')->nullable()->constrained('clinic_rooms');
 \->date('date'); \->time('start_time'); \->time('end_time'); \->string('status')->default('pending'); \->string('reason')->nullable(); \->timestamps(); }); }
 public function down(){ Schema::dropIfExists('appointments'); } };
