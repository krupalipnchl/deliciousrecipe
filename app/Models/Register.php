<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HAsFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model{
    //use HasFactory;
    public $table_name = 'register';

    public $table_field = ['name', 'email', 'password'];
}