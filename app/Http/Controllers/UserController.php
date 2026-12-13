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

        $user = User::create($incommingData);
        Auth::login($user);
        return redirect('/')->with("success", "Thank you for  creating an account.");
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
            return redirect('/')->with("success", "You have successfully logged in.");
        } else {
            return redirect('/')->with("failure", "Wrong username or password");
        }
    }

    public function logout(Request $request)
    {

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/')->with("success", "You are now logged out.");
    }

    public function user_posts(User $user)
    {
        $posts = $user->posts()->latest()->get();
        $postCount = $user->posts()->count();
        return view('profile-posts', ["posts" => $posts, "username" => $user->username, "postCount" => $postCount]);
    }
}
