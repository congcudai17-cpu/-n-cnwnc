<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration{ public function up(){ Schema::create('payments',function(Blueprint \){ \->id(); \->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete(); \->unsignedInteger('amount')->default(0); \->string('method')->default('cash'); \->string('status')->default('unpaid'); \->timestamps();}); } public function down(){ Schema::dropIfExists('payments'); } };
