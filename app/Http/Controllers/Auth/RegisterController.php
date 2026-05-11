<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:user,shelter,admin'],
            'shelter_name' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        if (Schema::hasColumn('users', 'role')) {
            $user->role = $request->role;
        }

        if (Schema::hasColumn('users', 'shelter_name')) {
            $user->shelter_name = $request->role === 'shelter'
                ? $request->shelter_name
                : null;
        }

        $user->save();

        Auth::login($user);
        if ($user->role === 'admin') {
            return redirect('/admin-dashboard');
        }

        if ($user->role === 'shelter') {
            return redirect('/shelter-dashboard');
        }

        return redirect('/');
    }
}