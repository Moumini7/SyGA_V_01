<?php

namespace App\Http\Controllers;

use App\Models\Programme;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    // Affiche la liste des programmes
    public function index()
    {
        $programmes = Programme::all();
        return view('programme.index', compact('programmes'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('programme.create');
    }

    // Enregistre un nouveau programme
    public function store(Request $request)
    {
        $request->validate([
            'nom_court' => 'required|string|max:50',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Programme::create($request->all());

        return redirect()->route('programmes.create')->with('success', 'Programme créé avec succès.');
    }

    // Affiche les détails d’un programme
    public function show(Programme $programme)
    {
        return view('programme.show', compact('programme'));
    }

    // Affiche le formulaire d’édition
    public function edit(Programme $programme)
    {
        return view('programme.edit', compact('programme'));
    }

    // Met à jour un programme
    public function update(Request $request, Programme $programme)
    {
        $request->validate([
            'nom_court' => 'required|string|max:50',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $programme->update($request->all());

        return redirect()->route('programmes.index')->with('success', 'Programme mis à jour avec succès.');
    }

    // Supprime un programme
    public function destroy(Programme $programme)
    {
        $programme->delete();

        return redirect()->route('programmes.index')->with('success', 'Programme supprimé avec succès.');
    }
}