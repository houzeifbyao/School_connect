<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Responsable;

class responsableController extends Controller
{
    public function AjoutResponsableAdmin(){
        return view('responsables.ajoutResponsable');
    }


    public function ListeResponsableAdmin(){
        $responsable = Responsable::where('etatResponsable', 1)->get();
        return view('responsables.listeResponsable',['responsable'=>$responsable]);
    }

    public function supprimer($id)
    {

        $responsable = Responsable::findOrFail($id);
        $responsable->etatResponsable=0;
        $responsable->save();
        return redirect()->route('listeResponsableAd')->with('success', 'le responsable a été supprimé avec succès.');
    }

    public function store(Request $request)
    {
        $responsable = new Responsable;
        $responsable->nom = $request->input('nom');
        $responsable->prenom = $request->input('prenom');
        $responsable->sexe = $request->input('sexe');
        $responsable->email = $request->input('email');
        $responsable->telephone = $request->input('telephone');
        $responsable->poste = $request->input('poste');
        $responsable->nomEcole = $request->input('nomEcole');
        $responsable->etatResponsable = 1;
        $responsable->save();

        // Récupérer la liste complète des produits après l'enregistrement
        $responsable = Responsable::where('etatResponsable', 1)->get();

        return redirect()->route('ajoutResponsableAd',)->with('success', 'le responsable a été ajouter avec succès');

    }



}
