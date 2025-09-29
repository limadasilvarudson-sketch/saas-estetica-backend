<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToBusiness;

class Service extends Model {
    use BelongsToBusiness;
    protected $fillable=['business_id','service_category_id','name','duration_minutes','buffer_before','buffer_after','price','default_commission_percent','active'];
}