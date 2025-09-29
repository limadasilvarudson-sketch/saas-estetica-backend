<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { public function up(){
  Schema::create('users', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->string('name'); $t->string('email')->unique();
    $t->string('password'); $t->enum('role',['owner','manager','pro','cashier','reception'])->default('manager');
    $t->rememberToken(); $t->timestamps();
  });
} public function down(){ Schema::dropIfExists('users'); }};