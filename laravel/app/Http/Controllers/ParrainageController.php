<?php

namespace App\Http\Controllers;

use App\Models\Parrainage;
use App\Models\Enfant;
use App\Models\Parrain;
use Illuminate\Http\Request;

class ParrainageController extends Controller
{
    public function index()
    {
        $parrainages = Parrainage::with('enfant', 'parrain')->paginate(10);
        return view('parrainages.index', compact('parrainages'));
    }

    public function create()
    {
        $enfants = Enfant::all();
        $parrains = Parrain::all();
        return view('parrainages.create', compact('enfants', 'parrains'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'enfant_id' => 'required|exists:enfants,id',
            'parrain_id' => 'required|exists:parrains,id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date',
            'frequence' => 'required|string|max:255',
            'montant' => 'required|numeric',
            'statut' => 'required|string|max:255',
        ]);

        Parrainage::create($request->all());

        return redirect()->route('parrainages.index')->with('success', 'Parrainage créé avec succès.');
    }

    public function show(Parrainage $parrainage)
    {
        return view('parrainages.show', compact('parrainage'));
    }

    public function edit(Parrainage $parrainage)
    {
        $enfants = Enfant::all();
        $parrains = Parrain::all();
        return view('parrainages.edit', compact('parrainage', 'enfants', 'parrains'));
    }

    public function update(Request $request, Parrainage $parrainage)
    {
        $request->validate([
            'enfant_id' => 'required|exists:enfants,id',
            'parrain_id' => 'required|exists:parrains,id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date',
            'frequence' => 'required|string|max:255',
            'montant' => 'required|numeric',
            'statut' => 'required|string|max:255',
        ]);

        $parrainage->update($request->all());

        return redirect()->route('parrainages.index')->with('success', 'Parrainage mis à jour avec succès.');
    }

    public function destroy(Parrainage $parrainage)
    {
        $parrainage->delete();
        return redirect()->route('parrainages.index')->with('success', 'Parrainage supprimé avec succès.');
    }
}
