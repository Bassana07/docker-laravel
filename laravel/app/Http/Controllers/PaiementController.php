<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Parrainage;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('parrainage')->paginate(10);
        return view('paiements.index', compact('paiements'));
    }

    public function create()
    {
        $parrainages = Parrainage::all();
        return view('paiements.create', compact('parrainages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'parrainage_id' => 'required|exists:parrainages,id',
            'date_paiement' => 'required|date',
            'montant' => 'required|numeric',
            'methode' => 'required|string|max:255',
            'statut' => 'required|string|max:255',
        ]);

        Paiement::create($request->all());

        return redirect()->route('paiements.index')->with('success', 'Paiement enregistré avec succès.');
    }

    public function show(Paiement $paiement)
    {
        return view('paiements.show', compact('paiement'));
    }

    public function edit(Paiement $paiement)
    {
        $parrainages = Parrainage::all();
        return view('paiements.edit', compact('paiement', 'parrainages'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        $request->validate([
            'parrainage_id' => 'required|exists:parrainages,id',
            'date_paiement' => 'required|date',
            'montant' => 'required|numeric',
            'methode' => 'required|string|max:255',
            'statut' => 'required|string|max:255',
        ]);

        $paiement->update($request->all());

        return redirect()->route('paiements.index')->with('success', 'Paiement mis à jour avec succès.');
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return redirect()->route('paiements.index')->with('success', 'Paiement supprimé avec succès.');
    }
}
