<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use App\Models\Association;
use App\Models\Enfant;
use App\Models\Parrain;
use App\Models\Temoignage;
use App\Models\Commentaire;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function accueil()
    {
        $parrains=Parrain::all();
        $associations=Association::all();
        $enfants= Enfant::all();
        $actualites = Actualite::all();
        $tailleA = count($actualites);
        $actualites=Actualite::orderBy('created_at', 'desc')
        ->take(3)
        ->get();
        return view('accueil', compact( 'actualites','tailleA','enfants','associations','parrains'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function about()
    {
        return view('about');
    }


    public function actualite()
    {
        $enfants= Enfant::all();
        $actualites = Actualite::paginate(6);
        return view('blog',compact('actualites','enfants'));
    }

    public function blogDetail($id)
    {
        $enfants= Enfant::all();
        $details= Actualite::find($id);
        $nombreCommentaires = Commentaire::where('id_actualite', $id)->count();
        $commentairePosts = Commentaire::where('id_actualite', $id)->get();
        return view('blogdetails',compact('details','nombreCommentaires','commentairePosts','enfants'));
    }



}
