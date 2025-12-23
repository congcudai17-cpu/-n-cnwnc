<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Appointment extends Model{
 protected \=['patient_id','doctor_id','specialty_id','service_id','clinic_room_id','date','start_time','end_time','status','reason'];
 public function doctor(){ return \->belongsTo(Doctor::class); }
 public function patient(){ return \->belongsTo(User::class,'patient_id'); }
}
