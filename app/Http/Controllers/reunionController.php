<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class reunionController extends Controller
{
    public function AjoutReunionAdmin(){
        return view('reunions.ajoutReunion');
    }

    public function ListeReunionAdmin(){
        return view('reunions.listeReunion');
    }


}
