<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration{ public function up(){ Schema::create('services',function(Blueprint \){ \->id(); \->string('name'); \->unsignedInteger('price')->default(0); \->timestamps();}); } public function down(){ Schema::dropIfExists('services'); } };
