<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(){
  Schema::create('appointments', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->foreignId('professional_id')->constrained(); $t->foreignId('service_id')->constrained();
    $t->string('customer_name'); $t->string('customer_phone');
    $t->enum('origin',['admin','public'])->default('public');
    $t->enum('status',['pending','confirmed','done','no_show','canceled'])->default('pending');
    $t->timestamp('start_at'); $t->timestamp('end_at');
    $t->timestamp('confirmed_at')->nullable(); $t->timestamp('canceled_at')->nullable();
    $t->timestamp('remind_t60_at')->nullable(); $t->timestamp('remind_t30_at')->nullable(); $t->timestamp('remind_t15_at')->nullable();
    $t->timestamps();
  });
  Schema::create('commission_rules', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->foreignId('professional_id')->nullable()->constrained();
    $t->foreignId('service_id')->nullable()->constrained(); $t->decimal('percent',5,2); $t->decimal('min_amount',10,2)->nullable(); $t->timestamps();
  });
  Schema::create('commissions', function(Blueprint $t){
    $t->id(); $t->foreignId('business_id')->constrained(); $t->foreignId('appointment_id')->constrained(); $t->foreignId('professional_id')->constrained();
    $t->decimal('base_amount',10,2); $t->decimal('percent',5,2); $t->decimal('value',10,2); $t->timestamps();
  });
} public function down(){ Schema::dropIfExists('commissions'); Schema::dropIfExists('commission_rules'); Schema::dropIfExists('appointments'); }};