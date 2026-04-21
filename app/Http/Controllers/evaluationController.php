<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class evaluationController extends Controller
{
    public function AjoutEvaluationAdmin(){
        return view('evaluations.ajoutEvaluation');
    }

    public function ListeEvaluationAdmin(){
        return view('evaluations.listeEvaluation');
    }


}
