<?php

namespace App\Http\Controllers;

use App\Models\Association;
use App\Http\Requests\StoreAssociationRequest;
use App\Http\Requests\UpdateAssociationRequest;

class AssociationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $associations = Association::latest()->paginate(10);
        return view('portal.associations.index', compact('associations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('portal.associations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssociationRequest $request)
    {
        $association = new Association();
        $association->nom = $request->nom;
        $association->adresse = $request->adresse;
        $association->telephone = $request->telephone;
        $association->email = $request->email;
        $association->description = $request->description;

        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $nomOriginalDuFichierImage = $image->getClientOriginalName();
            $nouveauNomFichierImage = strtolower($nomOriginalDuFichierImage);
            $image->storeAs('public/associations/', $nouveauNomFichierImage);
            $association->photo = $nouveauNomFichierImage;
        }

        $association->save();
        return redirect()->route('associations.index')->with('success', 'Association ajoutée avec success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $association = Association::find($id);
        return view('portal.associations.show', compact('association'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $association = Association::find($id);
        return view('portal.associations.edit', compact('association'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAssociationRequest $request, $id)
    {
        $association = Association::find($id);
        $association->nom = $request->nom;
        $association->adresse = $request->adresse;
        $association->telephone = $request->telephone;
        $association->email = $request->email;
        $association->description = $request->description;

        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $nomOriginalDuFichierImage = $image->getClientOriginalName();
            $nouveauNomFichierImage = strtolower($nomOriginalDuFichierImage);
            $image->storeAs('public/associations/', $nouveauNomFichierImage);
            $association->photo = $nouveauNomFichierImage;
        }

        $association->update();
        return redirect()->route('associations.index')->with('success', 'Association modifiée');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $association = Association::find($id);
        $association->delete();
        return redirect()->route('associations.index')->with('success', 'Association supprimée');
    }

    public function showModal($id)
    {
        $association = Association::findOrFail($id);
        return response()->json([
            'modalPhoto' => $association->photo ? asset('storage/associations/' . $association->photo) : null,
            'modalDate' => 'Créée le ' . $association->created_at->format('d/m/Y') . ' à ' . $association->created_at->format('H:i'),
            'modalDescription' => $association->description,
            'modalNom' => $association->nom,
            'modalAdresse' => $association->adresse,
            'modalTelephone' => $association->telephone,
            'modalEmail' => $association->email
        ]);
    }
}
