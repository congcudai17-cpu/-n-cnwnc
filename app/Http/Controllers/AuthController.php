<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =============================
    // HIỂN THỊ FORM ĐĂNG NHẬP
    // =============================
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // =============================
    // XỬ LÝ ĐĂNG NHẬP
    // =============================
    public function login(Request $request)
    {
        // Validate
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Dữ liệu đăng nhập
        $credentials = $request->only('email', 'password');

        // Thử đăng nhập
        if (Auth::attempt($credentials, $request->filled('remember'))) {

            // Chống tấn công session fixation
            $request->session()->regenerate();

            return redirect('/')
                ->with('success', 'Đăng nhập thành công.');
        }

        // Sai mật khẩu hoặc email
        return back()
            ->withErrors(['email' => 'Sai email hoặc mật khẩu.'])
            ->withInput();
    }

    // =============================
    // HIỂN THỊ FORM ĐĂNG KÝ
    // =============================
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // =============================
    // XỬ LÝ ĐĂNG KÝ
    // =============================
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Tạo user
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Tự đăng nhập ngay sau khi đăng ký
        Auth::login($user);

        return redirect('/')
            ->with('success', 'Đăng ký và đăng nhập thành công.');
    }

    // =============================
    // ĐĂNG XUẤT
    // =============================
    public function logout(Request $request)
    {
        Auth::logout();

        // Xóa session tránh lỗi bảo mật
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Bạn đã đăng xuất.');
    }
}
