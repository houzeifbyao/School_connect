<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class coursController extends Controller
{
    public function AjoutCoursAdmin(){
        return view('cours.ajoutCours');
    }

    public function ListeCoursAdmin(){
        return view('cours.listeCours');
    }
    public function ListeCoursParent(){
        return view('cours.listeCours');
    }


}
