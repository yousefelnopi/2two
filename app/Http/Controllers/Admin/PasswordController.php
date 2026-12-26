<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function request()
    {
        return view('admin.auth.forgot');
    }

    public function email(Request $request)
    {
        Password::sendResetLink($request->validate(['email' => 'required|email']));

        return back()->with('success', 'لو الإيميل صح، هيوصلك لينك.');
    }

    public function edit(Request $request, string $token)
    {
        return view('admin.auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset($data, function ($user, string $password) {
            $user->forceFill([
                'password' => $password, // بيتشفر من الـ cast في User
                'remember_token' => Str::random(60),
            ])->save();
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('admin.login')->with('success', 'الباسورد اتغير.')
            : back()->withErrors(['email' => __($status)]);
    }
}
