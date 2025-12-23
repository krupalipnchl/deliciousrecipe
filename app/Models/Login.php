<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HAsFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model{
    //use HasFactory;
    public $table_name = 'login';

    public $table_field = ['email', 'password'];
}