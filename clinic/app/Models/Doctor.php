<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Doctor extends Model{
 protected \=['user_id','specialty_id','bio','years_experience','start_time','end_time','slot_minutes'];
 public function user(){ return \->belongsTo(User::class); }
 public function specialty(){ return \->belongsTo(Specialty::class); }
}
