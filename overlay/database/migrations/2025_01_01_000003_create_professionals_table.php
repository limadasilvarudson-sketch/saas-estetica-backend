<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(){
  Schema::create('professionals', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->foreignId('user_id')->nullable()->constrained('users');
    $t->string('name'); $t->string('phone')->nullable(); $t->boolean('active')->default(true); $t->timestamps();
  });
} public function down(){ Schema::dropIfExists('professionals'); }};