<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\Register;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request){
        return redirect('/')->with('success', 'Logged in successfully!');
    }

    public function showRegister(){
        return view('register');
    }

    public function register(Request $request){
        return redirect('/')->with('success','Register is successfully!');
    }

    public function form_data(Request $request){
        $email = $request->email;
        $password = $request->password;

        DB::table('login')->insert([
            'email' => $email,
            'password' =>$password,
        ]);

        return redirect()->route('home')->with('success','Login Successfully!');
    }

    public function form(Request $request){
        $name = $request->name;
        $email = $request->email;
        $password = $request->password;

        DB::table('register')->insert([
            'name' =>$name,
            'email' =>$email,
            'password' =>$password,
        ]);      

        return redirect()->route('login')->with('success','Register Successfully!');
    }
}