<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create-post');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $post = $request->validate([
            'title' => ['required', 'min:5', 'max:255'],
            'body' => ['required']
        ]);

        $post['user_id'] = Auth::id();

        $post =  Post::create($post);
        return redirect("/posts/$post->id")->with("success", "Post created successfuly.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {

        $post['body'] =  str($post->body)->markdown([
            'html_input' => 'strip',
        ]);

        return view('single-post', ["post" => $post]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('edit-post', ["post" => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $incommingData = $request->validate([
            'title' => ['required', 'min:5', 'max:255'],
            'body' => ['required']
        ]);

        $post->update($incommingData);
        return redirect('/posts/'.$post->id)->with("success", "Post updated successfuly.");


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        $post->delete();
        
        return redirect('/profile/'. Auth::user()->username)->with("success", "Post deleted successfuly.");
       
    }
}
