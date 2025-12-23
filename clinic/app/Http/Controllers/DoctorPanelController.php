<?php
namespace App\Http\Controllers; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use App\Models\{Doctor,Appointment};
class DoctorPanelController extends Controller{
 public function index(Request \){ \=Doctor::where('user_id',Auth::id())->firstOrFail(); \=Appointment::with('patient')->where('doctor_id',\->id)->latest(); if(\->status) \->where('status',\->status); \=\->paginate(20); return view('doctor.index',compact('rows','doc')); }
 public function setStatus(\,Request \){ \->validate(['status'=>'required|in:approved,canceled,done']); \=Doctor::where('user_id',Auth::id())->firstOrFail(); \=Appointment::where('doctor_id',\->id)->findOrFail(\); \->status=\->status; \->save(); return back()->with('ok','ау c?p nh?t'); }
}
