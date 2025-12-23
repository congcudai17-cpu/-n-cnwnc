<?php
namespace App\Http\Controllers; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class AuthWebController extends Controller{
  public function showLogin(){ return view('auth.login'); }
  public function login(Request \){ if(!Auth::attempt(\->only('email','password'))) return back()->with('err','Sai email/m?t kh?u'); \->session()->regenerate(); return redirect('/'); }
  public function logout(Request \){ Auth::logout(); \->session()->invalidate(); \->session()->regenerateToken(); return redirect('/login'); }
}
