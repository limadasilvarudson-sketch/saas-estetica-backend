<?php
namespace App\Http\Controllers;
use App\Models\{Appointment,Professional,Service};
use Illuminate\Http\Request;
use App\Jobs\SendWhatsappMessageJob;
use Carbon\Carbon;

class AppointmentController extends Controller {
  public function store(Request $r){
    $data=$r->validate([
      'professional_id'=>'required|exists:professionals,id',
      'service_id'=>'required|exists:services,id',
      'customer_name'=>'required','customer_phone'=>'required',
      'start_at'=>'required|date'
    ]);
    $service=Service::findOrFail($data['service_id']);
    $start=Carbon::parse($data['start_at']);
    $end=$start->copy()->addMinutes($service->duration_minutes+$service->buffer_after);
    $conflict=Appointment::where('professional_id',$data['professional_id'])
      ->where('status','!=','canceled')
      ->where(function($q) use($start,$end){ $q->where('start_at','<',$end)->where('end_at','>',$start); })
      ->exists();
    if($conflict) return response()->json(['message'=>'Horário indisponível'],422);
    $a=Appointment::create([ ...$data,'end_at'=>$end,'origin'=>$r->user()?->id?'admin':'public' ]);
    SendWhatsappMessageJob::dispatch($a->customer_phone, "Confirmação: {$service->name} em ".$a->start_at->format('d/m H:i'));
    $pro=Professional::find($a->professional_id);
    if($pro?->phone){ SendWhatsappMessageJob::dispatch($pro->phone, "Novo agendamento: {$service->name} com {$a->customer_name} em ".$a->start_at->format('d/m H:i')); }
    return $a;
  }
  public function cancel(Appointment $appointment){ $appointment->update(['status'=>'canceled','canceled_at'=>now()]); return $appointment; }
  public function slots(Request $r, Professional $professional){
    $date=Carbon::parse($r->query('date'));
    $weekday=$date->dayOfWeekIso%7;
    $schedules=$professional->schedules()->where('weekday',$weekday)->get();
    $slots=[];
    foreach($schedules as $s){
      $t=Carbon::parse($s->start_time); $end=Carbon::parse($s->end_time);
      while($t->lt($end)){ $slots[]=$t->format('H:i'); $t->addMinutes($s->slot_minutes); }
    }
    return ['date'=>$date->toDateString(),'slots'=>$slots];
  }
}