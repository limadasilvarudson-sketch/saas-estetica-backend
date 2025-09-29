<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToBusiness;

class Professional extends Model {
    use BelongsToBusiness;
    protected $fillable=['business_id','user_id','name','phone','active'];
    public function schedules(){ return $this->hasMany(\App\Models\ProfessionalSchedule::class); }
}