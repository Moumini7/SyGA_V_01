<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Pays;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    /**
     * Affiche la liste des projets.
     */
    public function index()
    {
        $projets = Projet::all();
        return view('projets.index', compact('projets'));
    }

    /**
     * Affiche le formulaire de création d’un projet.
     */
    public function create()
    {
        $pays = Pays::all();
        return view('projets.create');
    }

    /**
     * Stocke un nouveau projet en base.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'structure_id' => ['required', 'exists:structures,id'],
            'type' => ['required', 'in:Realise,En cours,A venir'],
            'titre' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
        ]);

        Projet::create($validated);

        return redirect()->route('projets.index')->with('success', 'Projet ajouté avec succès.');
    }

    /**
     * Affiche un projet spécifique.
     */
    public function show(Projet $projet)
    {
        return view('projets.show', compact('projet'));
    }

    /**
     * Affiche le formulaire d’édition d’un projet.
     */
    public function edit(Projet $projet)
    {
        return view('projets.edit', compact('projet'));
    }

    /**
     * Met à jour un projet spécifique.
     */
    public function update(Request $request, Projet $projet)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:Realise,En cours,A venir'],
            'titre' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
        ]);

        $projet->update($validated);

        return redirect()->route('projets.index')->with('success', 'Projet mis à jour avec succès.');
    }

    /**
     * Supprime un projet.
     */
    public function destroy(Projet $projet)
    {
        $projet->delete();

        return redirect()->route('projets.index')->with('success', 'Projet supprimé avec succès.');
    }
}