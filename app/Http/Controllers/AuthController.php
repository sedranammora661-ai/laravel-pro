<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showSignupStep1()
    {
        return view('auth.signup1');
    }

    public function storeSignupStep1(Request $request)
    {
        $request->validate([
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','string','min:4','confirmed'],
        ]);

        session([
            'signup.email' => $request->email,
            'signup.password_hash' => Hash::make($request->password),
        ]);

        return redirect()->route('signup.step2');
    }

    public function showSignupStep2()
    {
        if (!session()->has('signup.email')) {
            return redirect()->route('signup')->with('error', 'Please complete Step 1 first.');
        }

        return view('auth.signup2');
    }


    public function storeSignupStep2(Request $request)
    {
        if (!session()->has('signup.email')) {
            return redirect()->route('signup')->with('error', 'Please complete Step 1 first.');
        }

        $request->validate([
            'name' => ['required','string','max:255'],
            'image' => ['required','image'],
        ]);

        $imageName = $request->file('image')->getClientOriginalName()
            . "-" . time()
            . "." . $request->file('image')->getClientOriginalExtension();

        $request->file('image')->move(public_path('images/users'), $imageName);

        User::create([
            'name' => $request->name,
            'email' => session('signup.email'),
            'password' => session('signup.password_hash'),
            'image' => $imageName,
        ]);

        session()->forget(['signup.email','signup.password_hash']);

        return redirect()->route('login')->with('success', 'Account created. Please login.');
    }

    public function show()
    {
        return view('auth.logIn');
    }


    public function login(Request $request, AuthService $authService)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return back()->withErrors(['email' => 'Email or password invalid!']);
        }

        $request->session()->regenerate();


        $data = $authService->login($request->email, $request->password);
        session(['api_token' => $data['token']]);

        return redirect()->route('posts.index');
    }

    public function logout(Request $request, AuthService $authService)
    {
        if ($request->user()) {
            $authService->logout($request->user());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->forget('api_token');

        return redirect()->route('login');
    }
}
