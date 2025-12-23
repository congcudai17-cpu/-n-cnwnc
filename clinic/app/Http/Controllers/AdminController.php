<?php
namespace App\Http\Controllers; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use App\Models\{Appointment,Doctor};
class AdminController extends Controller{
 public function index(Request \){ abort_unless(Auth::user()?->role==='admin',403); \=Appointment::with(['doctor.user','patient'])->latest();
  if(\->status) \->where('status',\->status); if(\->doctor_id) \->where('doctor_id',\->doctor_id); if(\->date_from) \->whereDate('date','>=',\->date_from); if(\->date_to) \->whereDate('date','<=',\->date_to);
  \=\->paginate(20); \=Doctor::with('user')->get(); return view('admin.index',compact('rows','doctors')); }
 public function setStatus(\,Request \){ abort_unless(Auth::user()?->role==='admin',403); \->validate(['status'=>'required|in:pending,approved,canceled,done']); \=Appointment::findOrFail(\); \->status=\->status; \->save(); return back()->with('ok','ау c?p nh?t'); }
}
