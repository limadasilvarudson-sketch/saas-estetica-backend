<?php
namespace App\Services\Whatsapp;
use Illuminate\Support\Facades\Http;

class WhatsappService {
  public static function sendText(string $to, string $text){
    $phoneId=config('services.whatsapp.phone_id')??env('WHATSAPP_PHONE_ID');
    $token=config('services.whatsapp.token')??env('WHATSAPP_TOKEN');
    if(!$phoneId||!$token) return false;
    $url="https://graph.facebook.com/v20.0/{$phoneId}/messages";
    $payload=["messaging_product"=>"whatsapp","to"=>$to,"type"=>"text","text"=>["body"=>$text]];
    return Http::withToken($token)->post($url,$payload)->successful();
  }
}