<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{

    public function showCorrectHomePage(Request $request)
    {
        if (Auth::check()) {

            return view('hompage-feed');
        } else {
            return view("homepage");
        }
    }

    public function register(Request $request)
    {
        $incommingData = $request->validate([
            'username' => ["required", "min:4", "max:255"],
            "email" => ["required", "email", "max:255", Rule::unique("users", "email")],
            "password" => ["required", "min:6", "max:255", "confirmed"],
        ]);

        User::create($incommingData);
        return "user created";
    }

    public function login(Request $request)
    {
        $incomingData = $request->validate([
            "loginusername" => ["required"],
            "loginpassword" => ["required"],
        ]);

        $credential = [
            "username" => $incomingData["loginusername"],
            "password" => $incomingData["loginpassword"]
        ];

        if (Auth::attempt($credential)) {
            $request->session()->regenerate();
        } else {
            return "wrong credential";
        }
    }
}
