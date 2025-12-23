<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration{ public function up(){ Schema::create('medical_records',function(Blueprint \){ \->id(); \->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete(); \->text('diagnosis')->nullable(); \->text('note')->nullable(); \->timestamps();}); } public function down(){ Schema::dropIfExists('medical_records'); } };
