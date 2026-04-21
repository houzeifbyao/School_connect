<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Cours;

class CM1Controller extends Controller
{

    public function ListeCoursCM1(){
        $cours = Cours::where('etatCours', 5)->get();
        return view('cours.listeCoursCM1',['cours'=>$cours]);
    }

    public function ajoutCoursCM1(){
        return view('cours.ajoutCoursCM1');
    }

    public function classeCM1ajout(){
        return view('notes.ajoutCM1');
    }

    public function classeCM1liste(){
        $note = Note::where('etatNote', 5)->get();
        return view('notes.listeCM1',['note'=>$note]);
    }

    public function supprimer($id)
    {

        $note = Note::findOrFail($id);
        $note->etatNote=0;
        $note->save();
        return redirect()->route('listeCM1')->with('success', 'L"élève a été supprimé avec succès.');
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
        $note->etatNote = 5;
        $note->save();

        // Récupérer la liste complète après l'enregistrement
        $note = Note::where('etatNote', 1)->get();

        return redirect()->route('ajoutCM1',)->with('success', 'L"élève a été ajouter avec succès');

    }

    public function storeCoursCM1(Request $request)
    {
        $cours = new Cours;
        $cours->id;
        $cours->libelle = $request->input('libelle');
        $cours->nomEnseignant = $request->input('nomEnseignant');
        $cours->etatCours = 5;
        $cours->save();

        // Récupérer la liste complète après l'enregistrement
        $cours = Cours::where('etatCours', 1)->get();


        return redirect()->route('ajoutCoursCM1',)->with('success', 'L"élève a été ajouter avec succès');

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

        return redirect()->route('listeCM1')->with('success', 'L"élève a été modifier avec succès');;
    }
}
