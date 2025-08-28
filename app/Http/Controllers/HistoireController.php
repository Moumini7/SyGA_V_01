<?php

namespace App\Http\Controllers;

use App\Models\Histoire;
use Illuminate\Http\Request;

class HistoireController extends Controller
{

    public function create()
    {
        return view('histoires.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string',
            'auteur' => 'required|string',
            'contenu' => 'required|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('histoires', 'public');
        }

        $data['statut'] = 'en_attente';
        Histoire::create($data);

        return back()->with('success', 'Histoire enregistrée. En attente d’approbation.');
    }

    public function index()
    {
        $histoires = Histoire::latest()->paginate(10);
        return view('histoires.index', compact('histoires'));
    }

    public function approuver($id)
    {
        $histoire = Histoire::findOrFail($id);
        $histoire->update(['statut' => 'publie']);

        return back()->with('success', '✅ Histoire approuvée avec succès !');
    }
}