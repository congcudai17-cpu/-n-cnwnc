<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Trang danh sách bác sĩ để đặt lịch
     */
    public function index(Request $request)
    {
        $query = Doctor::query()->with('department');

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%")
                    ->orWhere('speciality', 'like', "%$q%");
            });
        }

        $doctors     = $query->paginate(12);
        $departments = Department::all();

        return view('booking.index', compact('doctors', 'departments'));
    }

    /**
     * Lọc bác sĩ theo khoa
     */
    public function byDepartment($departmentId)
    {
        $department  = Department::findOrFail($departmentId);
        $departments = Department::all();

        $doctors = Doctor::where('department_id', $departmentId)
            ->with('department')
            ->paginate(12);

        return view('booking.index', compact('department', 'departments', 'doctors'));
    }

    /**
     * Form tạo lịch khám
     */
    public function create($doctorId = null)
    {
        $doctor         = null;
        $availableSlots = [];

        if ($doctorId) {
            $doctor = Doctor::findOrFail($doctorId);

            $date  = request('date', now()->toDateString());
            $start = Carbon::parse("$date 08:00");
            $end   = Carbon::parse("$date 17:00");

            // Sinh slot 12 phút
            $slots = $this->generateSlots($start, $end, 12);

            // Slot đã được đặt
            $booked = Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_date', $date)
                ->pluck('appointment_time')
                ->map(fn($t) => substr($t, 0, 5))
                ->toArray();

            // Slot còn trống
            $availableSlots = array_values(array_diff($slots, $booked));
        }

        $doctors = Doctor::all();

        return view('appointments.create', compact('doctor', 'doctors', 'availableSlots'));
    }

    /**
     * Lưu lịch khám vào database
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id'        => 'required|exists:doctors,id',
            'patient_name'     => 'required|string|max:255',
            'patient_phone'    => 'required|string|max:20',
            'patient_email'    => 'nullable|email',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'note'             => 'nullable|string',
        ]);

        $data['status']  = 'pending';
        $data['user_id'] = Auth::id();

        Appointment::create($data);

        return redirect()
            ->route('appointments.my')
            ->with('success', 'Đặt lịch thành công!');
    }

    /**
     * Danh sách lịch khám của tôi
     */
    public function myAppointments()
    {
        $appointments = Appointment::where('user_id', Auth::id())
            ->with(['doctor.department', 'medicalRecord'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        return view('appointments.my', compact('appointments'));
    }

    /**
     * Chi tiết 1 lịch khám (ở mức lịch hẹn)
     */
    public function show($id)
    {
        $appointment = Appointment::with(['doctor.department', 'medicalRecord'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('appointments.show', compact('appointment'));
    }

    /**
     * Xem hồ sơ khám chi tiết (Medical Record) cho 1 lịch
     * Sau này dùng route('appointments.record', $id)
     */
    public function showRecord($id)
    {
        $appointment = Appointment::with(['doctor.department', 'medicalRecord'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $record = $appointment->medicalRecord;

        if (!$record) {
            return redirect()
                ->route('appointments.show', $appointment->id)
                ->with('error', 'Hồ sơ khám cho lịch này chưa được cập nhật.');
        }

        return view('medical-records.show', compact('appointment', 'record'));
    }

    /**
     * Tạo slot 12 phút
     */
    private function generateSlots($start, $end, $minutes = 12)
    {
        $slots   = [];
        $current = $start->copy();

        while ($current->lt($end)) {
            $slots[] = $current->format('H:i');
            $current->addMinutes($minutes);
        }

        return $slots;
    }
}
