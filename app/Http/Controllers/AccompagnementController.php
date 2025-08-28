<?php

namespace App\Http\Controllers;

use App\Models\Accompagnement;
use Illuminate\Http\Request;

class AccompagnementController extends Controller
{
    public function index()
    {
        $accompagnements = Accompagnement::all();
        return view('accompagnement.index', compact('accompagnements'));
    }

    public function create()
    {
        return view('accompagnement.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_court' => 'required|string|max:50',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Accompagnement::create($request->all());

        return redirect()->route('accompagnements.create')->with('success', 'Accompagnement enregistré avec succès.');
    }

    public function show(Accompagnement $accompagnement)
    {
        return view('accompagnement.show', compact('accompagnement'));
    }

    public function edit(Accompagnement $accompagnement)
    {
        return view('accompagnement.edit', compact('accompagnement'));
    }

    public function update(Request $request, Accompagnement $accompagnement)
    {
        $request->validate([
            'nom_court' => 'required|string|max:50',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $accompagnement->update($request->all());

        return redirect()->route('accompagnement.index')->with('success', 'Accompagnement mis à jour avec succès.');
    }

    public function destroy(Accompagnement $accompagnement)
    {
        $accompagnement->delete();

        return redirect()->route('accompagnements.index')->with('success', 'Accompagnement supprimé avec succès.');
    }
}