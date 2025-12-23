<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Department;

class HomeController extends Controller
{
    public function index()
    {
        // Bác sĩ nổi bật + chuyên khoa
        $departments = Department::all();
        $featuredDoctors = Doctor::latest()->take(8)->get();

        return view('home', compact('departments', 'featuredDoctors'));
    }

    // 👉 Trang liên hệ
    public function contact()
    {
        return view('contact'); // nhớ tạo file contact.blade.php
    }
}
