<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class AppointmentAdminController extends Controller
{
    /**
     * Danh sách tất cả cuộc hẹn (cho admin)
     */
    public function index()
    {
        $appointments = Appointment::with(['doctor.department', 'user', 'medicalRecord'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);

        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * Xem chi tiết 1 cuộc hẹn (cho admin)
     */
    public function show($id)
    {
        $appointment = Appointment::with(['doctor.department', 'user', 'medicalRecord'])
            ->findOrFail($id);

        return view('admin.appointments.show', compact('appointment'));
    }

    /**
     * Form nhập / sửa hồ sơ khám cho 1 cuộc hẹn
     */
    public function editRecord($id)
    {
        $appointment = Appointment::with(['doctor.department', 'user', 'medicalRecord'])
            ->findOrFail($id);

        $record = $appointment->medicalRecord; // có thể null

        return view('admin.appointments.record-form', compact('appointment', 'record'));
    }

    /**
     * Lưu hồ sơ khám (diagnosis, notes, prescription, file, follow_up_date, status)
     */
    public function updateRecord(Request $request, $id)
    {
        $appointment = Appointment::with('medicalRecord')->findOrFail($id);

        $data = $request->validate([
            'diagnosis'      => 'nullable|string',
            'notes'          => 'nullable|string',
            'prescription'   => 'nullable|string',
            'follow_up_date' => 'nullable|date',
            'status'         => 'required|in:pending,confirmed,completed,cancelled',
            'attachment'     => 'nullable|file|max:20480', // tối đa 20MB
        ]);

        // Chuẩn bị dữ liệu cho bảng medical_records
        $recordData = [
            'appointment_id' => $appointment->id,
            'doctor_id'      => $appointment->doctor_id,
            'user_id'        => $appointment->user_id,
            'diagnosis'      => $data['diagnosis'] ?? null,
            'notes'          => $data['notes'] ?? null,
            'prescription'   => $data['prescription'] ?? null,
            'follow_up_date' => $data['follow_up_date'] ?? null,
        ];

        // Xử lý file đính kèm nếu có
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('medical_records', 'public');
            $recordData['attachment'] = $path;
        }

        // Nếu đã có hồ sơ thì update, chưa có thì tạo mới
        if ($appointment->medicalRecord) {
            $appointment->medicalRecord->update($recordData);
        } else {
            MedicalRecord::create($recordData);
        }

        // Cập nhật trạng thái cuộc hẹn
        $appointment->status = $data['status'];
        $appointment->save();

        return redirect()
            ->route('admin.appointments.show', $appointment->id)
            ->with('success', 'Cập nhật hồ sơ khám thành công.');
    }
}
