<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index()
    {
        $newsletters = Newsletter::latest()->paginate(10);
        return view('portal.newsletter', compact('newsletters'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'email' => 'required|email|max:255|unique:newsletters,email'
        ]);
        $newslettre = new Newsletter();
        $newslettre->email = $validate['email'];
        $newslettre->save();
        return redirect()->back()->with('success','Vous êtes inscrit à notre newsletter');
    }
}
