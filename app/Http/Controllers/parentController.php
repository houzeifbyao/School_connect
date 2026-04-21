<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parents;
use App\Models\User;
use App\Models\Messagerie;
use Illuminate\Support\Facades\Auth;

class parentController extends Controller
{

    public function InscriptionParent()
    {
        return view('parents.inscriptionParent');
    }

    public function ConnexionParent()
    {
        return view('parents.connexionParent');
    }

    public function tableaubordParent(){
        return view('parents.dashboardParent');
    }

    public function tableauParent(){
        return view('parents.TableauBordParent');
    }

    public function AjoutParentAdmin(){
        return view('parents.ajoutParent');
    }

    public function ListeParentAdmin(){
        $parents = Parents::where('etatParent', 1)->get();
        return view('parents.listeParent',['parents'=>$parents]);
    }

    public function supprimer($id)
    {

        $parents = Parents::findOrFail($id);
        $parents->etatParent=0;
        $parents->save();
        return redirect()->route('listeParentAd')->with('success', 'Le parent a été supprimé avec succès.');
    }

    public function store(Request $request)
    {
        $parents = new Parents;
        $parents->nom = $request->input('nom');
        $parents->prenom = $request->input('prenom');
        $parents->email = $request->input('email');
        $parents->tel = $request->input('tel');
        $parents->nbEnfants = $request->input('nbEnfants');
        $parents->nomEcole = $request->input('nomEcole');
        $parents->etatParent = 1;
        $parents->save();

        // Récupérer la liste complète des produits après l'enregistrement
        $Parents = Parents::where('etatParent', 1)->get();

        return redirect()->route('ajoutParentAd',)->with('success', 'Le parent a été ajouter avec succès');

    }

    public function edit($id)
    {
        $parents = Parents::findOrFail($id);
        return view('mdfparent', ['parents' => $parents]);
    }

    public function update(Request $request, $id)
    {
        $parents= Parents::findOrFail($id);
        $parents->nom = $request->input('nom');
        $parents->prenom = $request->input('prenom');
        $parents->email = $request->input('email');
        $parents->tel = $request->input('tel');
        $parents->nbEnfants = $request->input('nbEnfants');
        $parents->nomEcole = $request->input('nomEcole');
        $parents->etatParent = 1;
        $parents->save();

        return redirect()->route('listeParentAd')->with('success', 'Le parent a été modifier avec succès');;
    }

    public function EnvoyerMessage(User $user){
        
        return view('parents.envoyerMessage',compact('user'));
    }



}
