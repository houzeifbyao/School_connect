<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ecoleController extends Controller
{
    public function AjoutEcoleAdmin(){
        return view('ecoles.ajoutEcole');
    }

    public function ListeEcoleAdmin(){
        return view('ecoles.listeEcole');
    }


}
