<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class layoutController extends Controller
{
    public function tableaubordAdmin(){
        return view('admin.dashboardAdmin');
    }




    public function pageacceuil(){
        return view('home');
    }


    public function tableauAdmin(){
        return view('admin.TableauBordAdmin');
    }


    public function profilAdmin(){
        return view('profil');
    }

    


























}
