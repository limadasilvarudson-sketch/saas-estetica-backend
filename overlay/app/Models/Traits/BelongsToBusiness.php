<?php
namespace App\Models\Traits;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToBusiness {
    protected static function bootBelongsToBusiness(){
        static::addGlobalScope('business', function(Builder $q){
            if($bId = auth()->user()->business_id ?? null){
                $q->where($q->getModel()->getTable().'.business_id', $bId);
            }
        });
    }
    protected static function booted(){
        static::creating(function($m){
            if(!$m->business_id && ($bId = auth()->user()->business_id ?? null)){
                $m->business_id = $bId;
            }
        });
    }
}