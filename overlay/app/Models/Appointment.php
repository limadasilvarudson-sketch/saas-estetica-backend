<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToBusiness;

class Appointment extends Model {
    use BelongsToBusiness;
    protected $fillable=['business_id','professional_id','service_id','customer_name','customer_phone','origin','status','start_at','end_at'];
    protected $casts=['start_at'=>'datetime','end_at'=>'datetime'];
}