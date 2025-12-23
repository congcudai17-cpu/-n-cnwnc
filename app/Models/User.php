<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Các field cho phép gán hàng loạt.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        // sau này có thể thêm: 'phone', 'address', 'avatar', ...
    ];

    /**
     * Các field ẩn khi convert sang array/json.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Ép kiểu field.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed', // Laravel 10 tự hash khi lưu
    ];

    /**
     * Quan hệ 1 user có nhiều lịch khám
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Quan hệ 1 user có nhiều hồ sơ bệnh án
     */
    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }
}
