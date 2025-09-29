<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToBusiness;

class ProfessionalSchedule extends Model {
    use BelongsToBusiness;
    protected $fillable=['business_id','professional_id','weekday','start_time','end_time','slot_minutes'];
}