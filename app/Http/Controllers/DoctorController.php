<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('name', 'like', "%$q%");
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        $doctors = $query->paginate(12);
        $departments = Department::all();

        return view('doctors.index', compact('doctors', 'departments'));
    }

    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.show', compact('doctor'));
    }
}
