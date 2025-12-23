<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'department_id',
        'position',
        'speciality',
        'description',
        'experience_years',
        'rating',
        'avatar',
        'clinic_name',
        'work_days',
        'work_time',
    ];

    /**
     * Ép kiểu (cast) cho các trường đặc biệt
     */
    protected $casts = [
        'experience_years' => 'integer',
        'rating' => 'decimal:1',
    ];

    /**
     * Quan hệ với khoa (department)
     * 1 bác sĩ thuộc 1 khoa
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Quan hệ lịch khám
     * 1 bác sĩ có nhiều appointment
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Quan hệ hồ sơ bệnh án
     * 1 bác sĩ có thể tạo nhiều medical_record
     */
    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }
}
