<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Inertia\Inertia;

class AuthController
{
    public function showLogin(Request $request)
    {
        $redirect = $request->query('redirect');
        if (is_string($redirect) && str_starts_with($redirect, '/')) {
            $request->session()->put('url.intended', $redirect);
        }

        return Inertia::render('Auth/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.']);
        }
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function showRegister(Request $request)
    {
        $role = in_array($request->query('role'), ['buyer', 'vendor'], true) ? $request->query('role') : null;

        return Inertia::render('Auth/Register', ['selectedRole' => $role]);
    }

    public function register(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|unique:users', 'password' => ['required', PasswordRule::defaults(), 'confirmed'], 'role' => 'required|in:buyer,vendor']);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
        $user->assignRole($data['role']);
        if ($data['role'] === 'vendor') {
            $user->vendorProfile()->create(['store_name' => $data['name'], 'slug' => str($data['name'])->slug().'-'.$user->id]);
        }
        Auth::login($user);

        return redirect('/dashboard');
    }

    public function showForgotPassword()
    {
        return Inertia::render('Auth/ForgotPassword');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);
        Password::sendResetLink($data);

        return back()->with('success', 'If an account exists for that email, a password reset link has been sent.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return Inertia::render('Auth/ResetPassword', ['token' => $token, 'email' => (string) $request->query('email', '')]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => ['required', PasswordRule::defaults(), 'confirmed']]);
        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });
        if ($status === Password::PASSWORD_RESET) {
            return redirect('/login')->with('success', 'Your password has been reset. You can now sign in.');
        }

        return back()->withErrors(['email' => 'This password reset link is invalid or has expired.']);
    }

    public function showChangePassword(Request $request)
    {
        return Inertia::render('Auth/ChangePassword', ['role' => $request->user()->hasRole('vendor') ? 'vendor' : 'buyer']);
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate(['current_password' => 'required|string', 'password' => ['required', PasswordRule::defaults(), 'confirmed']]);
        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }
        $request->user()->forceFill(['password' => Hash::make($data['password'])])->save();
        $request->session()->regenerate();

        return back()->with('success', 'Your password has been changed successfully.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function becomeSeller(Request $request)
    {
        $user = $request->user();

        abort_unless($user->hasRole('buyer'), 403);

        $user->syncRoles('vendor');
        $user->vendorProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'store_name' => $user->name,
                'slug' => Str::slug($user->name).'-'.$user->id,
                'status' => 'pending',
                'kyc_status' => 'pending',
            ],
        );

        return redirect('/dashboard')->with('success', 'Your seller account is ready. Complete your payout profile to start selling.');
    }
}
