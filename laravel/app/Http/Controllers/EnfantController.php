<?php

namespace App\Http\Controllers;

use App\Models\Enfant;
use App\Models\Association;
use App\Http\Requests\StoreEnfantRequest;
use App\Http\Requests\UpdateEnfantRequest;

class EnfantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enfants = Enfant::with('association')->latest()->paginate(10);
        return view('portal.enfants.index', compact('enfants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $associations = Association::all();
        return view('portal.enfants.create', compact('associations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEnfantRequest $request)
    {
        $enfant = new Enfant();
        $enfant->nom = $request->nom;
        $enfant->prenom = $request->prenom;
        $enfant->date_naissance = $request->date_naissance;
        $enfant->sexe = $request->sexe;
        $enfant->pays = $request->pays;
        $enfant->situation = $request->situation;
        $enfant->actif = $request->actif ?? false;
        $enfant->association_id = $request->association_id;

        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $nomOriginalDuFichierImage = $image->getClientOriginalName();
            $nouveauNomFichierImage = strtolower($nomOriginalDuFichierImage);
            $image->storeAs('public/enfants_photos/', $nouveauNomFichierImage);
            $enfant->photo = $nouveauNomFichierImage;
        }

        $enfant->save();
        return redirect()->route('enfants.index')->with('success', 'Enfant ajouté avec success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $enfant = Enfant::find($id);
        return view('portal.enfants.show', compact('enfant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $enfant = Enfant::find($id);
        $associations = Association::all();
        return view('portal.enfants.edit', compact('enfant', 'associations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEnfantRequest $request, $id)
    {
        $enfant = Enfant::find($id);
        $enfant->nom = $request->nom;
        $enfant->prenom = $request->prenom;
        $enfant->date_naissance = $request->date_naissance;
        $enfant->sexe = $request->sexe;
        $enfant->pays = $request->pays;
        $enfant->situation = $request->situation;
        $enfant->actif = $request->actif ?? false;
        $enfant->association_id = $request->association_id;

        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $nomOriginalDuFichierImage = $image->getClientOriginalName();
            $nouveauNomFichierImage = strtolower($nomOriginalDuFichierImage);
            $image->storeAs('public/enfants_photos/', $nouveauNomFichierImage);
            $enfant->photo = $nouveauNomFichierImage;
        }

        $enfant->update();
        return redirect()->route('enfants.index')->with('success', 'Enfant modifié');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $enfant = Enfant::find($id);
        $enfant->delete();
        return redirect()->route('enfants.index')->with('success', 'Enfant supprimé');
    }

    public function showModal($id)
    {
        $enfant = Enfant::findOrFail($id);
        return response()->json([
            'modalPhoto' => $enfant->photo ? asset('storage/enfants_photos/' . $enfant->photo) : null,
            'modalDate' => 'Né(e) le ' . $enfant->date_naissance->format('d/m/Y'),
            'modalDescription' => $enfant->prenom . ' ' . $enfant->nom,
            'modalDetails' => [
                'Pays' => $enfant->pays,
                'Sexe' => $enfant->sexe,
                'Situation' => $enfant->situation,
                'Association' => $enfant->association->nom ?? 'Non affilié'
            ]
        ]);
    }
}
