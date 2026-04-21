<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class noteController extends Controller
{
    public function AjoutNoteAdmin(){
        return view('notes.ajoutNote');
    }

    public function ListeNoteAdmin(){
        return view('notes.listeNote');
    }
    public function ListeNoteParent(){
        return view('notes.listeNote');
    }


}
