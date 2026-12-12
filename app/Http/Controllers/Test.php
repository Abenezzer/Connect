<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Test extends Controller
{

    public function homepage(Request $request) {
        $list_of_name = ["Abenezer", "Bubu", "Zege"];
        return view("homepage", ["names" => $list_of_name]);
    }

    public function about(Request $request)  {
        return view("single-post");
    }

   
}
