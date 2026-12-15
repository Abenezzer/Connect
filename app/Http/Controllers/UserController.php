<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Constants\Format;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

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

    public function manageAvatarForm()
    {
        return view('manage-avatar');
    }

    public function storeAvatar(Request $request)
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'max:5120'], // max 5 MB (5120 KB)
        ]);

        if ($request->hasFile('avatar')) {
            $user = User::findOrFail(Auth::user()->id);
            if ($user->image_link && ! str_starts_with($user->image_link, 'http')) {

                if (Storage::disk('public')->exists($user->image_link)) {
                    Storage::disk('public')->delete($user->image_link);
                }
            }
            
            $manager = new ImageManager(new Driver());
            $image  = $manager->decode($request->file('avatar'));
            $imageData = $image->cover(120,120)->encodeUsingFileExtension('jpg', quality: 85);
            $fileName = $user->username . $user->id . '.jpg';
            Storage::disk('public')->put("avatars/$fileName", $imageData);
            $user->image_link = $fileName;
            $user->save();
            return back()->with('success', 'Profile Saved Successfuly.');
        }
    }
}
