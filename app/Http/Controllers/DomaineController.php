<?php

namespace App\Http\Controllers;

use App\Models\Domaine;
use Illuminate\Http\Request;

class DomaineController extends Controller
{
    /**
     * Affiche la liste des domaines.
     */
    public function index()
    {
        $domaines = Domaine::all();
        return view('domaine.index', compact('domaines'));
    }

    /**
     * Affiche le formulaire de création d’un domaine.
     */
    public function create()
    {
        return view('domaine.create');
    }

    /**
     * Enregistre un nouveau domaine.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        try {
            Domaine::create([
                'nom' => $request->nom,
                'description' => $request->description,
            ]);

            return redirect()->route('domaines.create')->with('success', 'Le domaine a été enregistré avec succès.');
        } catch (\Exception $e) {
            // Tu peux logguer l'erreur si nécessaire : Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Une erreur s’est produite lors de l’enregistrement.');
        }
    }


    /**
     * Affiche les détails d’un domaine.
     */
    public function show($id)
    {
        $domaine = Domaine::findOrFail($id);
        return view('domaine.show', compact('domaine'));
    }

    /**
     * Affiche le formulaire d’édition.
     */
    public function edit($id)
    {
        $domaine = Domaine::findOrFail($id);
        return view('domaine.edit', compact('domaine'));
    }

    /**
     * Met à jour un domaine.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        try {
            $domaine = Domaine::findOrFail($id);

            $domaine->update([
                'nom' => $request->nom,
                'description' => $request->description,
            ]);

            return redirect()
                ->route('domaines.index')
                ->with('success', 'Domaine mis à jour avec succès.');
        } catch (\Exception $e) {


            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une erreur s’est produite lors de la mise à jour du domaine.');
        }
    }


    /**
     * Supprime un domaine.
     */
    public function destroy($id)
    {
        $domaine = Domaine::findOrFail($id);
        $domaine->delete();

        return redirect()->route('domaines.index')->with('success', 'Domaine supprimé avec succès.');
    }
}