<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(){
  Schema::create('professional_schedules', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->foreignId('professional_id')->constrained();
    $t->tinyInteger('weekday'); $t->time('start_time'); $t->time('end_time'); $t->integer('slot_minutes')->default(15); $t->timestamps();
  });
  Schema::create('schedule_exceptions', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->foreignId('professional_id')->constrained();
    $t->date('date'); $t->time('start_time')->nullable(); $t->time('end_time')->nullable(); $t->boolean('is_block')->default(true); $t->string('note')->nullable(); $t->timestamps();
  });
} public function down(){ Schema::dropIfExists('schedule_exceptions'); Schema::dropIfExists('professional_schedules'); }};