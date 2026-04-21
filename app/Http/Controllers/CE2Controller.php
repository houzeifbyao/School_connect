<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Cours;

class CE2Controller extends Controller
{

    public function ListeCoursCE2(){
        $cours = Cours::where('etatCours', 4)->get();
        return view('cours.listeCoursCE2',['cours'=>$cours]);
    }

    public function ajoutCoursCE2(){
        return view('cours.ajoutCoursCE2');
    }

    public function classeCE2ajout(){
        return view('notes.ajoutCE2');
    }

    public function classeCE2liste(){
        $note = Note::where('etatNote', 4)->get();
        return view('notes.listeCE2',['note'=>$note]);
    }

    public function supprimer($id)
    {

        $note = Note::findOrFail($id);
        $note->etatNote=0;
        $note->save();
        return redirect()->route('listeCE2')->with('success', 'L"élève a été supprimé avec succès.');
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
        $note->etatNote = 4;
        $note->save();

        // Récupérer la liste complète après l'enregistrement
        $note = Note::where('etatNote', 1)->get();

        return redirect()->route('ajoutCE2',)->with('success', 'L"élève a été ajouter avec succès');

    }

    public function storeCoursCE2(Request $request)
    {
        $cours = new Cours;
        $cours->id;
        $cours->libelle = $request->input('libelle');
        $cours->nomEnseignant = $request->input('nomEnseignant');
        $cours->etatCours = 4;
        $cours->save();

        // Récupérer la liste complète après l'enregistrement
        $cours = Cours::where('etatCours', 1)->get();


        return redirect()->route('ajoutCoursCE2',)->with('success', 'L"élève a été ajouter avec succès');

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
        $note->etatNote = 4;
        $note->save();

        return redirect()->route('listeCE2')->with('success', 'L"élève a été modifier avec succès');;
    }

}
