<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class bulletinController extends Controller
{
    public function AjoutBulletinAdmin(){
        return view('bulletins.ajoutBulletin');
    }

    public function ListeBulletinAdmin(){
        return view('bulletins.listeBulletin');
    }


}
