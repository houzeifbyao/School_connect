<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class anneeController extends Controller
{
    public function AjoutAnneeScolaireAdmin(){
        return view('annees.ajoutAnnee');
    }

    public function ListeAnneeScolaireAdmin(){
        return view('annees.listeAnnee');
    }


}
