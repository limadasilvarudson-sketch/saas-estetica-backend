<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(){
  Schema::create('service_categories', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->string('name'); $t->timestamps();
  });
  Schema::create('services', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained();
    $t->foreignId('service_category_id')->nullable()->constrained('service_categories');
    $t->string('name'); $t->integer('duration_minutes'); $t->integer('buffer_before')->default(0); $t->integer('buffer_after')->default(0);
    $t->decimal('price',10,2); $t->decimal('default_commission_percent',5,2)->default(0); $t->boolean('active')->default(true); $t->timestamps();
  });
} public function down(){ Schema::dropIfExists('services'); Schema::dropIfExists('service_categories'); }};