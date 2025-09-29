<?php
namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller {
  public function index(){ return Service::orderBy('name')->get(); }
  public function store(Request $r){
    $data=$r->validate(['name'=>'required','duration_minutes'=>'required|integer','price'=>'required|numeric','buffer_before'=>'integer','buffer_after'=>'integer','service_category_id'=>'nullable|integer']);
    return Service::create($data);
  }
  public function update(Request $r, Service $service){ $service->update($r->all()); return $service; }
  public function destroy(Service $service){ $service->delete(); return response()->noContent(); }
}