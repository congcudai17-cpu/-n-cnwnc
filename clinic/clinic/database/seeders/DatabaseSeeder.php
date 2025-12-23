<?php
namespace Database\Seeders; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
use App\Models\{User,Specialty,Service,ClinicRoom,Doctor};
class DatabaseSeeder extends Seeder{
 public function run(){
  \=User::updateOrCreate(['email'=>'admin@example.com'],['name'=>'Admin','password'=>Hash::make('password'),'role'=>'admin']);
  \=User::updateOrCreate(['email'=>'patient@example.com'],['name'=>'Patient','password'=>Hash::make('password'),'role'=>'patient']);
  \=User::updateOrCreate(['email'=>'doc1@example.com'],['name'=>'BS. An','password'=>Hash::make('password'),'role'=>'doctor']);
  foreach(['N?i t?ng quát','Nhi','Da li?u','RHM','Tai mui h?ng'] as \){ Specialty::firstOrCreate(['name'=>\]); }
  foreach([['Khám t?ng quát',150000],['Siêu âm',200000],['Xét nghi?m co b?n',180000]] as \){ Service::firstOrCreate(['name'=>\[0]],['price'=>\[1]]); }
  foreach(['Phòng 101','Phòng 102','Phòng 201'] as \){ ClinicRoom::firstOrCreate(['name'=>\]); }
  \=Specialty::first(); Doctor::updateOrCreate(['user_id'=>\->id],['specialty_id'=>\->id,'bio'=>'Kinh nghi?m 7 nam','years_experience'=>7,'start_time'=>'08:00','end_time'=>'11:00','slot_minutes'=>30]);
 }
}
