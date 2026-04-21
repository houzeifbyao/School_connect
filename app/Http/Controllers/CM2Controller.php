<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Cours;

class CM2Controller extends Controller
{

    public function ListeCoursCM2(){
        $cours = Cours::where('etatCours', 6)->get();
        return view('cours.listeCoursCM2',['cours'=>$cours]);
    }

    public function ajoutCoursCM2(){
        return view('cours.ajoutCoursCM2');
    }

    public function classeCM2ajout(){
        return view('notes.ajoutCM2');
    }


    public function classeCM2liste(){
        $note = Note::where('etatNote', 6)->get();
        return view('notes.listeCM2',['note'=>$note]);
    }

    public function supprimer($id)
    {

        $note = Note::findOrFail($id);
        $note->etatNote=0;
        $note->save();
        return redirect()->route('listeCM2')->with('success', 'L"élève a été supprimé avec succès.');
    }

    public function store(Request $request)
    {
        $note = new Note;
        $note->nomPrenom = $request->input('nomPrenom');
        $note->evaluation = $request->input('evaluation');
        $note->dictee = $request->input('dictee');
        $note->redaction = $request->input('redaction');
        $note->calculMental = $request->input('calculMental');
        $note->probleme = $request->input('probleme');
        $note->edusivip = $request->input('edusivip');
        $note->histogeo = $request->input('histogeo');
        $note->ecm = $request->input('ecm');
        $note->etatNote = 6;
        $note->save();

        // Récupérer la liste complète après l'enregistrement
        $note = Note::where('etatNote', 1)->get();

        return redirect()->route('ajoutCM2',)->with('success', 'L"élève a été ajouter avec succès');

    }

    public function storeCoursCM2(Request $request)
    {
        $cours = new Cours;
        $cours->id;
        $cours->libelle = $request->input('libelle');
        $cours->nomEnseignant = $request->input('nomEnseignant');
        $cours->etatCours = 6;
        $cours->save();

        // Récupérer la liste complète après l'enregistrement
        $cours = Cours::where('etatCours', 1)->get();


        return redirect()->route('ajoutCoursCM2',)->with('success', 'L"élève a été ajouter avec succès');

    }

    public function edit($id)
    {
        $note = Note::findOrFail($id);
        return view('mdfnote', ['note' => $note]);
    }

    public function update(Request $request, $id)
    {
        $note= Note::findOrFail($id);
        $note->nomPrenom = $request->input('nomPrenom');
        $note->evaluation = $request->input('evaluation');
        $note->dictee = $request->input('dictee');
        $note->redaction = $request->input('redaction');
        $note->calculMental = $request->input('calculMental');
        $note->probleme = $request->input('probleme');
        $note->edusivip = $request->input('edusivip');
        $note->histogeo = $request->input('histogeo');
        $note->ecm = $request->input('ecm');
        $note->etatNote = 1;
        $note->save();

        return redirect()->route('listeCM2')->with('success', 'L"élève a été modifier avec succès');;
    }
}
