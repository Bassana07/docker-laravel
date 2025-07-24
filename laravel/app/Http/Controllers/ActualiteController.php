<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreActualiteRequest;
use App\Http\Requests\UpdateActualiteRequest;

class ActualiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $actualites = Actualite::latest()->paginate(10);
        return view('portal.actualite.index', compact('actualites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('portal.actualite.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreActualiteRequest $request)
    {
        $actualite = new Actualite();
        $actualite->titre = $request->titre;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $nomOriginalDuFichierImage = $image->getClientOriginalName();
            $nouveauNomFichierImage = strtolower($nomOriginalDuFichierImage);
            $image->storeAs('public/image/pub/', $nouveauNomFichierImage);
            $actualite->image = $nouveauNomFichierImage;
        }
        $actualite->description = $request->description;
        $actualite->auteur=$request->auteur;
        $actualite->save();
        return redirect()->route('actualite.index')->with('success', 'Actualité ajoutée avec success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $actualite = Actualite::find($id);
        return view('portal.actualite.show', compact('actualite'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $actualite = Actualite::find($id);
        return view('portal.actualite.edit', compact('actualite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateActualiteRequest $request, $id)
    {
        $actualite =  Actualite::find($id);
        $actualite->titre = $request->titre;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $nomOriginalDuFichierImage = $image->getClientOriginalName();
            $nouveauNomFichierImage = strtolower($nomOriginalDuFichierImage);
            $image->storeAs('public/image/pub/', $nouveauNomFichierImage);
            $actualite->image = $nouveauNomFichierImage;
        }
        $actualite->description = $request->description;
        $actualite->auteur=$request->auteur;
        $actualite->update();
        return redirect()->route('actualite.index')->with('success', 'Actualité modifiée');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $actualite = Actualite::find($id);
        $actualite->delete();
        return redirect()->route('actualite.index')->with('success', 'Actualité supprimée');
    }

    public function showModal($id)
    {
        $actualite = Actualite::findOrFail($id);
        return response()->json([
            'modalImage' => asset('storage/image/pub/' . $actualite->image),
            'modalDate' => 'Publié par l\'administrateur le ' . $actualite->created_at->format('d/m/Y') . ' à ' . $actualite->created_at->format('H:i'),
            'modalDescription' => $actualite->description,
            'modalTitre' => $actualite->titre
        ]);
    }
}
