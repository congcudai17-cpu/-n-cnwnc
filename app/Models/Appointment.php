<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'user_id',
        'patient_name',
        'patient_phone',
        'patient_email',
        'appointment_date',
        'appointment_time',
        'note',
        'status',
        // Nếu sau này thêm cột ngày tái khám ở bảng appointments thì bật dòng dưới:
        // 'follow_up_date',
    ];

    /**
     * Ép kiểu cho một số field ngày tháng
     */
    protected $casts = [
        'appointment_date' => 'date',
        // Nếu có follow_up_date:
        // 'follow_up_date'    => 'date',
    ];

    /**
     * Quan hệ với bác sĩ
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Quan hệ với user (bệnh nhân)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quan hệ với hồ sơ khám bệnh (Medical Record)
     * Mỗi cuộc hẹn chỉ có 1 hồ sơ khám.
     */
    public function medicalRecord(): HasOne
    {
        return $this->hasOne(MedicalRecord::class, 'appointment_id');
    }
}
