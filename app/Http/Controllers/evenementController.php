<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Evenement;
use App\Models\Parents;
use App\Mail\sendmail;
use Illuminate\Support\Facades\Mail;




class evenementController extends Controller
{
    public function AjoutEvenementAdmin(){
        return view('evenements.ajoutEvenement');
    }

    public function listeEvenementAdmin(){
        return view('evenements.listeEvenement');
    }

    public function index()
    {
        $evenement = Evenement::all();
        $parents = Parent::all();
        return view('messages.evenementPub', compact('evenement', 'parents'));
    }

    public function sendMessages(Request $request)
    {
        $evenement = Evenement::findOrFail($request->evenement_id);
        $parentIds = $request->input('parents_id');

        $evenement->parents()->sync($parentIds);

        foreach ($evenement->parents as $parent) {
            // Mail::raw("Message pour l'événement: {$evenement->titre}", function ($message) use ($parent) {
            //     $message->to($parent->email)->subject('EPP ADUCA');
            // });

            Mail::to($parent->email)->send(new sendMail($evenement));
        }

        return redirect()->back()->with('success', 'Messages envoyés avec succès !');
    }

    public function ListeEvenement(){
        $evenement = Evenement::where('etatEvenement', 1)->get();
        return view('evenements.listeEvenement',['evenement'=>$evenement]);
    }

    public function supprimer($id)
    {

        $evenement = Evenement::findOrFail($id);
        $evenement->etatEvenement=0;
        $evenement->save();
        return redirect()->route('listeEvenement')->with('success', 'l"Eleve a été supprimé avec succès.');
    }

    public function store(Request $request)
    {
        $evenement = new Evenement();
        $evenement->image = $request->input('image');
        $evenement->titre = $request->input('titre');
        $evenement->date = $request->input('date');
        $evenement->description = $request->input('description');
        $evenement->etatEvenement = 1;
        $evenement->save();

        // Récupérer la liste complète des évènement après l'enregistrement
        $evenement = Evenement::where('etatEvenement', 1)->get();

        return redirect()->route('ajoutEvenementAd',)->with('success', 'l"evènement a été ajouter avec succès');

    }


}
