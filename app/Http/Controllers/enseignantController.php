<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use Illuminate\Http\Request;

class enseignantController extends Controller
{
    public function AjoutEnseignantAdmin(){
        return view('enseignants.ajoutEnseignant');
    }

    public function ListeEnseignantAdmin(){
        $enseignant = Enseignant::where('etatEnseignant', 1)->get();
        return view('enseignants.listeEnseignant',['enseignant'=>$enseignant]);
    }

    public function supprimer($id)
    {

        $enseignant = Enseignant::findOrFail($id);
        $enseignant->etatEnseignant=0;
        $enseignant->save();
        return redirect()->route('listeEnseignantAd')->with('success', 'l"Eleve a été supprimé avec succès.');
    }

    public function store(Request $request)
    {
        $enseignant = new Enseignant;
        $enseignant->nom = $request->input('nom');
        $enseignant->prenom = $request->input('prenom');
        $enseignant->sexe = $request->input('sexe');
        $enseignant->email = $request->input('email');
        $enseignant->telephone = $request->input('telephone');
        $enseignant->classe = $request->input('classe');
        $enseignant->nomEcole = $request->input('nomEcole');
        $enseignant->etatEnseignant = 1;
        $enseignant->save();

        // Récupérer la liste complète des produits après l'enregistrement
        $enseignant = Enseignant::where('etatEnseignant', 1)->get();

        return redirect()->route('ajoutEnseignantAd',)->with('success', 'l"Elève a été ajouter avec succès');

    }




}
