<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
    public function store(Request $request)
    {
        $name =$request->name;
        $email = $request->email;
        $message = $request->message;

        DB::table('contact')->insert([
            'name'=>$name,
            'email'=>$email,
            'message'=>$message,
        ]);

        return redirect()->route('contact')->with('success','Message sent Successfully!');
    }
}