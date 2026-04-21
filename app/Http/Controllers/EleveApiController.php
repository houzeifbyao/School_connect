<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use Illuminate\Http\Request;

class EleveApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Eleve::where('etatEleve', 1)->get(),
            200
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:20',
            'lieuNais' => 'required|string|max:255',
            'dateNais' => 'required|date',
            'classe' => 'required|string|max:255',
            'numParent' => 'required|string|max:50',
        ]);

        $eleve = Eleve::create($data + ['etatEleve' => 1]);

        return response()->json([
            'message' => 'Élève créé',
            'data' => $eleve
        ], 201);
    }

    public function show(Eleve $eleve)
    {
        if ($eleve->etatEleve != 1) {
            return response()->json(['message' => 'Élève introuvable'], 404);
        }

        return response()->json($eleve, 200);
    }

    public function update(Request $request, Eleve $eleve)
    {
        if ($eleve->etatEleve != 1) {
            return response()->json(['message' => 'Élève introuvable'], 404);
        }

        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'sexe' => 'sometimes|required|string|max:20',
            'lieuNais' => 'sometimes|required|string|max:255',
            'dateNais' => 'sometimes|required|date',
            'classe' => 'sometimes|required|string|max:255',
            'numParent' => 'sometimes|required|string|max:50',
        ]);

        $eleve->update($data);

        return response()->json([
            'message' => 'Élève modifié',
            'data' => $eleve
        ], 200);
    }

    public function destroy(Eleve $eleve)
    {
        $eleve->etatEleve = 0; // soft delete maison
        $eleve->save();

        return response()->json(['message' => 'Élève supprimé'], 200);
    }
}