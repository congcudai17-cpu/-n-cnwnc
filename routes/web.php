<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppointmentAdminController;
use App\Http\Controllers\AIController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// -----------------------------
// 1) TRANG CHỦ
// -----------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');

// -----------------------------
// 2) BÁC SĨ
// -----------------------------
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{id}', [DoctorController::class, 'show'])->name('doctors.show');

// -----------------------------
// 3) LIÊN HỆ
// -----------------------------
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// -----------------------------
// 4) ĐẶT LỊCH (PUBLIC + FORM)
// -----------------------------
Route::get('/booking', [AppointmentController::class, 'index'])->name('booking');
Route::get('/booking/department/{department}', [AppointmentController::class, 'byDepartment'])->name('booking.byDepartment');
Route::get('/booking/search', [AppointmentController::class, 'search'])->name('booking.search');

Route::get('/appointments/create/{doctor?}', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

// -----------------------------
// 5) LOGIN / REGISTER (GUEST)
// -----------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// -----------------------------
// 6) CÁC ROUTE YÊU CẦU LOGIN
// -----------------------------
Route::middleware('auth')->group(function () {

    // Đăng xuất
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // LỊCH KHÁM CỦA TÔI
    Route::get('/appointments/my', [AppointmentController::class, 'myAppointments'])
        ->name('appointments.my');

    // XEM HỒ SƠ KHÁM CHI TIẾT (Medical Record) CHO 1 LỊCH
    Route::get('/appointments/my/{id}/record', [AppointmentController::class, 'showRecord'])
        ->name('appointments.record');

    // CHI TIẾT 1 LỊCH KHÁM (user xem)
    // ĐỂ SAU /appointments/my ... để tránh bị đè route
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])
        ->whereNumber('id')
        ->name('appointments.show');

    // -----------------------------
    // ADMIN
    // -----------------------------
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Danh sách & chi tiết lịch khám
        Route::get('/appointments', [AppointmentAdminController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/{id}', [AppointmentAdminController::class, 'show'])
            ->whereNumber('id')
            ->name('appointments.show');

        // Nhập / lưu hồ sơ khám cho 1 lịch
        Route::get('/appointments/{id}/record/edit', [AppointmentAdminController::class, 'editRecord'])
            ->whereNumber('id')
            ->name('appointments.record.edit');

        Route::post('/appointments/{id}/record', [AppointmentAdminController::class, 'updateRecord'])
            ->whereNumber('id')
            ->name('appointments.record.update');
    });
});

// -----------------------------
// 7) CHAT AI – 4 SẢN PHẨM
// -----------------------------
Route::prefix('ai')->name('ai.')->group(function () {

    // 4 trang AI
    Route::get('/assistant-booking', [AIController::class, 'assistantBooking'])->name('assistant.booking');
    Route::get('/smart-checkup',     [AIController::class, 'smartCheckup'])->name('smart.checkup');
    Route::get('/consult',           [AIController::class, 'consult'])->name('consult');
    Route::get('/reminder',          [AIController::class, 'reminder'])->name('reminder');

    // API chat chung cho 4 trang
    Route::post('/chat', [AIController::class, 'chat'])->name('chat');

    // (TƯƠNG THÍCH CŨ) Nếu view cũ vẫn gọi route('ai.assistant') hoặc route('ai.assistant.send')
    // thì giữ alias để khỏi lỗi:
    Route::get('/assistant', fn() => redirect()->route('ai.assistant.booking'))->name('assistant');
    Route::post('/assistant/send', [AIController::class, 'chat'])->name('assistant.send');
});
