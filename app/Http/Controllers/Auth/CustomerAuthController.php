<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class CustomerAuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }
    public function showLogin()    { return view('auth.login'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            ...$data,
            'password'  => Hash::make($data['password']),
            'role'      => 'customer',
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->route('shop.index');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // អនុញ្ញាតតែ customer ដែលគណនី Active
        if (Auth::attempt(
            [...$credentials, 'role' => 'customer', 'is_active' => true],
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->intended(route('shop.index'));
        }

        return back()
            ->withErrors(['email' => 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ ឬគណនីត្រូវបានផ្អាក'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.index');
    }
}