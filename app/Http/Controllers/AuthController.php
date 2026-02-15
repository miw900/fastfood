<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect('/orders');
            } elseif ($user->role === 'customer') {
                return redirect('/menu');
            }
        }

        return back()->withErrors(['login_error' => 'Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {

        $request->validate([
            'username' => 'required',            
            'password' => 'required',
        ]);        
        
        $user = User::create([
            'username' => $request->username,        
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);
        

        Auth::login($user);

        return redirect('/')->with('success', 'Registrasi berhasil. Anda sekarang login sebagai pengunjung.');
    }

    // admin 
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.user', compact('users'));
    }
    public function edit(Request $request, $id)
    {
        $user = User::find($id);
        return view('admin.edit', compact('user'));
    }
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();

        return redirect('admin.user')->with('success', 'User updated successfully.');
    }
    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect('admin.user')->with('success', 'User deleted successfully.');
    }
}
