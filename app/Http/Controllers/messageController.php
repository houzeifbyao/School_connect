<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evenement;
use App\Models\Parents;
use App\Models\Responsable;
use App\Models\User;
use App\Models\Messagerie;
use Illuminate\Support\Facades\Auth;


class messageController extends Controller
{
    public function AjoutMessageAdmin(){
        return view('messages.ajoutMessage');
    }


    public function AccueilMessage(){
        return view('messages.accueilMessage');
    }

    public function PublierEvenement(){
        $evenement = Evenement::Where('etatEvenement', 1)->get();
        $parents = Parents::Where('etatParent', 1)->get();
        return view('messages.evenementPub', ['evenement'=>$evenement, 'parents'=>$parents]);

    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'message' => 'required|string',
            'receiver_id' => 'required|exists:users,id',

        ]);

        $message = new Messagerie();
        $message->message = $request->input('message');
        $message->sender_id = Auth::id();
        $message->receiver_id = $request->input('receiver_id');
        $message->save();


        return redirect()->route('pageMessageParent',)->with('success', 'Message envoyé');
    }

    public function index(){

        $messages = Messagerie::with('sender')->where("receiver_id", Auth::user()->id)->get();
        return view('messages.listeMessage',compact('messages'));
    }

    // $user = Auth::user();
    // dd($user); // Vérifiez si l'utilisateur est correctement récupéré


    public function EnvoyerMessage(Responsable $responsable)
    {
        // dd(Auth::id());
        $responsable = Responsable::where('etatResponsable', 1)->get();
        return view('parents.envoyerMessage', compact('responsable'));
    }




}
