<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Show the login page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Show the registration page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function register()
    {
        return view('auth.register');
    }
    /**
     * Handle the registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|numeric|digits_between:7,15',
            'country_code' => 'required|string|starts_with:+',
        ], [
            'phone.numeric' => 'The phone number must contain only numbers.',
            'phone.digits_between' => 'The phone number must be between 7 and 15 digits.',
        ]);

        $fullPhone = $request->country_code . (int)$request->phone;

        // Check if phone number is unique
        if (User::where('phone', $fullPhone)->exists()) {
            return back()->withErrors(['phone' => 'The phone number has already been taken.'])->withInput();
        }

        $otp = rand(100000, 999999);
        
        // Store registration data and OTP in session
        session([
            'registration_data' => [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password, // Will hash on create
                'phone' => $fullPhone,
                'otp_code' => $otp,
                'otp_expires_at' => now()->addMinutes(10)->timestamp,
            ]
        ]);

        return redirect()->route('otp.verify')
            ->with('success', 'Please verify your phone number. Your code is: ' . $otp);
    }

    public function showVerifyOtp()
    {
        if (!session('registration_data')) {
            return redirect()->route('register')->withErrors(['session' => 'Session expired. Please register again.']);
        }
        $otp = session('registration_data')['otp_code'] ?? null;
        return view('auth.verify-otp', ['otp' => $otp]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $data = session('registration_data');

        if (!$data || (string)$data['otp_code'] !== (string)$request->otp || now()->timestamp > $data['otp_expires_at']) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP code.']);
        }

        // Create User
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
            'role' => 'customer',
            'phone_verified_at' => now(),
        ]);

        // Clear session data
        Session::forget('registration_data');

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Phone verified! Welcome to QuickBite.');
    }

    /**
     * Handle the login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string',
        ], [
            'email.exists' => 'No account found with this email address.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect admin to dashboard, customer to home
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
