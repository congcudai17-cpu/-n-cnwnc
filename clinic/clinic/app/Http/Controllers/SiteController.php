<?php
namespace App\Http\Controllers; use Illuminate\Http\Request; use App\Models\{Doctor,Specialty,Appointment};
use Carbon\Carbon; use Illuminate\Support\Facades\Auth;

class SiteController extends Controller{
 public function home(){ \=Specialty::orderBy('name')->get(); \=Doctor::with('user','specialty')->limit(6)->get(); return view('home',compact('specs','docs')); }
 public function doctors(Request \){ \=Doctor::with('user','specialty'); if(\->specialty_id) \->where('specialty_id',\->specialty_id); \=\->paginate(12); return view('doctors.index',compact('rows')); }
 public function showDoctor(\){ \=Doctor::with('user','specialty')->findOrFail(\); return view('doctors.show',compact('doc')); }
 public function slots(\,Request \){ \=\->date?:date('Y-m-d'); \=Doctor::findOrFail(\); \=Carbon::parse(\"{\} {\->start_time}\"); \=Carbon::parse(\"{\} {\->end_time}\"); \=Appointment::where('doctor_id',\)->whereDate('date',\)->pluck('start_time')->all(); \=array_flip(\); \=[]; for(\=\->copy(); \->lt(\); \->addMinutes(\->slot_minutes)){ \=\->format('H:i:s'); if(!isset(\[\])) \[]=\->format('H:i'); } return response()->json(['date'=>\,'slots'=>\]); }
 public function book(\,Request \){ \->validate(['date'=>'required|date','time'=>'required']); \=Auth::user(); if(!\) abort(403); \=Doctor::findOrFail(\); \=Carbon::parse(\->date.' '.\->time); \=\->copy()->addMinutes(\->slot_minutes);
  Appointment::create(['patient_id'=>\->id,'doctor_id'=>\->id,'specialty_id'=>\->specialty_id,'date'=>\->date,'start_time'=>\->format('H:i:s'),'end_time'=>\->format('H:i:s'),'reason'=>\->reason,'status'=>'pending']); return redirect('/me')->with('ok','Ð?t l?ch thành công'); }
 public function me(){ \=Appointment::with('doctor.user')->where('patient_id',auth()->id())->latest()->get(); return view('me',compact('rows')); }
}
