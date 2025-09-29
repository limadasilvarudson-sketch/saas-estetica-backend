<?php
namespace App\Jobs;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ScheduleRemindersJob implements ShouldQueue {
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
  public function handle(){
    $now=now();
    $from=$now->copy(); $to=$now->copy()->addDay();
    $apps=Appointment::whereBetween('start_at',[$from,$to])->get();
    foreach($apps as $a){
      foreach([60=>'remind_t60_at',30=>'remind_t30_at',15=>'remind_t15_at'] as $min=>$col){
        $sendAt=(new Carbon($a->start_at))->subMinutes($min);
        if($sendAt->isFuture() && !$a->$col){
          SendWhatsappMessageJob::dispatch($a->customer_phone, "Lembrete: seu serviço {$a->service->name} às ".$a->start_at->format('H:i'))
            ->delay($sendAt);
          $a->$col=now(); $a->save();
        }
      }
    }
  }
}