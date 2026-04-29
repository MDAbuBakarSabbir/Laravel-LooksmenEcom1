<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class APIController extends Controller
{
    public function froudCheck(){
        return view('AdminDash.settings.api.fraudCheck');
    }
}
