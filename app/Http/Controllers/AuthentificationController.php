<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Auth;

class AuthentificationController extends Controller
{
    public function login(){
        return view('connexion');
    }

    public function register(){
        return view('inscription');
    }
}
