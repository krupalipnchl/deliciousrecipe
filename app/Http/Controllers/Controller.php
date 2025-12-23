<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function home() { return view('home'); }
    public function about() { return view('about'); }
    public function categories() { return view('categories'); }
    public function recipes() { return view('recipes'); }
    public function contact() { return view('contact'); }


    //use AutherizesRequests, DispatchesJobs, ValidatesRequests;
}

