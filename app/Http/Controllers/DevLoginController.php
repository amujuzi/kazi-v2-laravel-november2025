<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevLoginController extends Controller
{
    public function show()
    {
        $users = User::all();
        return view('dev.login', compact('users'));
    }

    public function login(Request $request)
    {
        $user = User::find($request->user_id);
        if ($user) {
            Auth::login($user);
            return redirect('/home');
        }
        return back()->with('error', 'User not found');
    }
}
