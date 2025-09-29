<?php
namespace App\Http\Controllers;
use App\Models\Professional;
use Illuminate\Http\Request;

class ProfessionalController extends Controller {
  public function index(){ return Professional::orderBy('name')->get(); }
  public function store(Request $r){ $data=$r->validate(['name'=>'required','phone'=>'nullable']); return Professional::create($data); }
  public function update(Request $r, Professional $professional){ $professional->update($r->all()); return $professional; }
  public function destroy(Professional $professional){ $professional->delete(); return response()->noContent(); }
}