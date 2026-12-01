<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Rules\Recaptcha;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return response()
            ->view('admin.auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function login(Request $request)
    {
        try {
            $validated = $request->validate([
                'tendangnhap' => 'required',
                'matkhau' => 'required',
                'g-recaptcha-response' => ['required', new Recaptcha],
            ], [
                'g-recaptcha-response.required' => 'Vui lòng xác thực bạn không phải là robot.'
            ]);

            $user = User::where('tendangnhap', $validated['tendangnhap'])
                ->where('matkhau', md5($validated['matkhau']))
                ->first();

            if ($user) {
                if ($user->trangthai != 1) {
                    throw ValidationException::withMessages([
                        'tendangnhap' => 'Tài khoản của bạn đang bị khóa hoặc chưa được kích hoạt.',
                    ]);
                }

                if (Schema::hasColumn('taikhoan', 'last_login')) {
                    $user->last_login = now();
                    $user->save();
                }

                Auth::login($user);
                $request->session()->regenerate();
                return redirect('admin');
            }

            throw ValidationException::withMessages([
                'tendangnhap' => 'Thông tin đăng nhập không chính xác.',
            ]);

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())
                ->withInput($request->except('matkhau'));
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}