<?php

namespace App\Http\Controllers;

use App\Models\Parrain;
use Illuminate\Http\Request;

class ParrainController extends Controller
{
    public function index()
    {
        $parrains = Parrain::paginate(10);
        return view('portal.parrains.index', compact('parrains'));
    }

    public function create()
    {
        return view('portal.parrains.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:parrains,email',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string|max:20',
        ]);

        Parrain::create($request->all());

        return redirect()->route('parrains.index')->with('success', 'Parrain ajouté avec succès.');
    }

    public function show(Parrain $parrain)
    {
        return view('portal.parrains.show', compact('parrain'));
    }

    public function edit(Parrain $parrain)
    {
        return view('portal.parrains.edit', compact('parrain'));
    }

    public function update(Request $request, Parrain $parrain)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:parrains,email,' . $parrain->id,
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string|max:20',
        ]);

        $parrain->update($request->all());

        return redirect()->route('parrains.index')->with('success', 'Parrain mis à jour avec succès.');
    }

    public function destroy(Parrain $parrain)
    {
        $parrain->delete();
        return redirect()->route('parrains.index')->with('success', 'Parrain supprimé avec succès.');
    }
}
