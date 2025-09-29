<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { public function up(){
  Schema::create('businesses', function(Blueprint $t){
    $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->string('timezone')->default('America/Fortaleza');
    $t->string('whatsapp')->nullable(); $t->string('stripe_customer_id')->nullable(); $t->timestamps();
  });
} public function down(){ Schema::dropIfExists('businesses'); }};