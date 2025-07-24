<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Requests\StoreContact;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('portal.contact', compact('contacts'));
    }

    public function show($id)
    {
        $contact = Contact::find($id);
        return view('portal.contactshow', compact('contact'));
    }

    public function store(StoreContact $request)
    {
        $contact = new Contact();
        $contact->nom = $request->nom;
        $contact->telephone = $request->telephone;
        $contact->email = $request->email;
        $contact->sujet = $request->sujet;
        $contact->description = $request->description;
        $contact->save();
        return redirect()->back()->with('success', 'Message envoyé avec succès');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return  redirect()->back()
            ->with('success', 'Contact supprimé avec succès.');
    }
}
