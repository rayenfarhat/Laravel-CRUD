<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\fournisseur;

class fournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = fournisseur::all(); 
        return view('fournisseurs.index', compact('fournisseurs'));  
    }

    public function create()
    {
        return view('fournisseurs.create'); 
    }

    public function store(Request $request)
    {
        $fournisseur = new fournisseur([
            'npr' => $request->input('npr'),
            'adresse' => $request->input('adresse'),
            'email' => $request->input('email'),
        ]);
        $fournisseur->save();
        return redirect('/fournisseurs')->with('success', 'fournisseur ajouté.');
    }

    public function show(string $id)
    {
        $fournisseur = fournisseur::find($id);
        return view('fournisseurs.show', compact('fournisseur'));
    }

    public function edit(string $id)
    {
        $fournisseur = fournisseur::find($id);
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    public function update(Request $request, string $id)
    {
        $fournisseur = fournisseur::find($id);
        $fournisseur->update($request->all());
        return redirect('/fournisseurs')->with('success', 'fournisseur modifié.');
    }

    public function destroy(string $id)
    {
        $fournisseur = fournisseur::find($id);
        $fournisseur->delete();
        return redirect('/fournisseurs')->with('success', 'fournisseurs supprimé.');
    }
}
