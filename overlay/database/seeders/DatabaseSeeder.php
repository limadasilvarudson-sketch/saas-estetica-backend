<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Business,User,Professional,Service,ProfessionalSchedule};

class DatabaseSeeder extends Seeder {
  public function run(){
    $biz=Business::create(['name'=>'Estética Bela','slug'=>'estetica-bela','whatsapp'=>'5584999999999']);
    User::create(['business_id'=>$biz->id,'name'=>'Owner','email'=>'owner@demo.com','password'=>bcrypt('password'),'role'=>'owner']);
    $pros=collect(['Ana','Bruno','Carla'])->map(fn($n)=>Professional::create(['business_id'=>$biz->id,'name'=>$n,'phone'=>'5584988887777']));
    $services=[['name'=>'Corte Feminino','duration_minutes'=>60,'price'=>80],['name'=>'Corte Masculino','duration_minutes'=>45,'price'=>50],['name'=>'Barba','duration_minutes'=>30,'price'=>35],['Coloração','duration_minutes'=>90,'price'=>160],['Sobrancelha','duration_minutes'=>20,'price'=>25],['Limpeza de Pele','duration_minutes'=>60,'price'=>120],['Manicure','duration_minutes'=>40,'price'=>45],['Pedicure','duration_minutes'=>50,'price'=>55]];
    foreach($services as $s){ Service::create(['business_id'=>$biz->id,'name'=>$s['name'],'duration_minutes'=>$s['duration_minutes'],'price'=>$s['price'],'default_commission_percent'=>40]); }
    foreach($pros as $pro){ for($d=1;$d<=6;$d++){ ProfessionalSchedule::create(['business_id'=>$biz->id,'professional_id'=>$pro->id,'weekday'=>$d,'start_time'=>'09:00','end_time'=>'18:00','slot_minutes'=>30]); } }
  }
}