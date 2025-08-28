<?php

namespace App\Http\Controllers;

use App\Models\Structure;
use App\Models\Domaine;
use App\Models\StructureFormee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StructureFormeeController extends Controller
{
    public function index()
    {
        $structuresFormees = StructureFormee::with('structure')->latest()->get();
        return view('structures_formees.index', compact('structuresFormees'));
    }

    public function create()
    {
        $structures = Structure::all();
        $domaines = Domaine::orderBy('nom')->get();
        return view('structures_formees.create', compact('structures', 'domaines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'structure_id' => 'required|exists:structures,id',
            'programme' => 'required|in:CtGA,GfC',
            'type_formation' => 'required|in:MS,MRL,Recyclage,Cofinancement',
            'annee' => 'required|digits:4|integer|min:2017|max:' . date('Y'),
            'titre_projet' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'nullable|date',
            'domaine_projet' => 'nullable|string|max:255',
            'zone_intervention' => 'nullable|string|max:255',
            'beneficiaires' => 'nullable|string|max:255',
            'montant_projet' => 'nullable|numeric',
            'montant_mobilise' => 'nullable|numeric',
            'rapport_pdf' => 'nullable|file|mimes:pdf|max:2048',
            'commentaire' => 'nullable|string',
        ]);

        $data = $request->all();

        // Gestion du fichier PDF
        if ($request->hasFile('rapport_pdf')) {
            $data['rapport_pdf'] = $request->file('rapport_pdf')->store('rapports_projets', 'public');
        }

        StructureFormee::create($data);

        return redirect()->route('structures-formees.index')
            ->with('success', 'Formation enregistrée avec succès.');
    }

    public function edit(StructureFormee $structureFormee)
    {
        $structures = Structure::all();
        $domaines = Domaine::orderBy('nom')->get();
        return view('structures_formees.edit', compact('structureFormee', 'structures', 'domaines'));
    }

    public function update(Request $request, StructureFormee $structureFormee)
    {
        $request->validate([
            'structure_id' => 'required|exists:structures,id',
            'programme' => 'required|in:CtGA,GfC',
            'type_formation' => 'required|in:MS,MRL,Recyclage,Cofinancement',
            'annee' => 'required|digits:4|integer|min:2017|max:' . date('Y'),
            'titre_projet' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'nullable|date',
            'domaine_projet' => 'nullable|string|max:255',
            'zone_intervention' => 'nullable|string|max:255',
            'beneficiaires' => 'nullable|string|max:255',
            'montant_projet' => 'nullable|numeric',
            'montant_mobilise' => 'nullable|numeric',
            'rapport_pdf' => 'nullable|file|mimes:pdf|max:2048',
            'commentaire' => 'nullable|string',
        ]);

        $data = $request->all();

        // Si un nouveau fichier est envoyé, on remplace l’ancien
        if ($request->hasFile('rapport_pdf')) {
            // Supprimer l’ancien fichier si existant
            if ($structureFormee->rapport_pdf && Storage::disk('public')->exists($structureFormee->rapport_pdf)) {
                Storage::disk('public')->delete($structureFormee->rapport_pdf);
            }

            $data['rapport_pdf'] = $request->file('rapport_pdf')->store('rapports_projets', 'public');
        }

        $structureFormee->update($data);

        return redirect()->route('structures-formees.index')
            ->with('success', 'Formation modifiée avec succès.');
    }

    public function destroy(StructureFormee $structureFormee)
    {
        // Supprimer aussi le fichier s’il existe
        if ($structureFormee->rapport_pdf && Storage::disk('public')->exists($structureFormee->rapport_pdf)) {
            Storage::disk('public')->delete($structureFormee->rapport_pdf);
        }

        $structureFormee->delete();

        return redirect()->route('structures-formees.index')
            ->with('success', 'Formation supprimée.');
    }

    public function show(StructureFormee $structureFormee)
    {
        return view('structures_formees.show', compact('structureFormee'));
    }
}