<?php

namespace App\Http\Controllers;

use App\Models\Suivi;
use App\Models\StructureFormee;
use Illuminate\Http\Request; // Assurez-vous que le modèle est importé correctement

class SuiviController extends Controller
{
    public function index()
    {
        $suivis = Suivi::with('structureFormee.structure')->latest()->get();
        return view('suivis.index', compact('suivis'));
    }

    public function create()
    {
        $structuresFormees = StructureFormee::with('structure')->get();
        return view('suivis.create', compact('structuresFormees'));
    }

    public function store(Request $request)
    {
        // Étape 1 : Validation des données entrantes
        $validated = $request->validate([
            'structure_formee_id'   => 'required|exists:structure_formees,id',
            'date_suivi'            => 'required|date',
            'action_realisee'       => 'required|string',
            'resultat_suivi'        => 'required|string',
            'difficulte_rencontree' => 'nullable|string',
            'solution_proposee'     => 'nullable|string',
            'suggestion_proposee'   => 'nullable|string',
            'suggestion_suiveur'    => 'nullable|string',
        ]);

        // Étape 2 : Contrôle de cohérence métier (ex. structure existante et active)
        $structureFormee = StructureFormee::find($validated['structure_formee_id']);

        if (!$structureFormee) {
            return back()->withInput()->with('error', 'Le projet sélectionné n’est pas valide.');
        }

        // Étape 3 : Sauvegarde dans un bloc sécurisé
        try {
            Suivi::create([
                'structure_formee_id'   => $validated['structure_formee_id'],
                'date_suivi'            => $validated['date_suivi'],
                'action_realisees'      => $validated['action_realisee'],
                'resultat_suivi'        => $validated['resultat_suivi'],
                'difficulte_rencontree' => $validated['difficulte_rencontree'],
                'solution_proposee'     => $validated['solution_proposee'],
                'suggestion_proposee'   => $validated['suggestion_proposee'],
                'suggestion_suiveur'    => $validated['suggestion_suiveur'],
            ]);

            return redirect()->route('suivis.index')->with('success', ' Le suivi a été enregistré avec succès.');
        } catch (\Exception $e) {

            return back()->withInput()->with('error', 'Une erreur s’est produite lors de l’enregistrement. Veuillez réessayer.');
        }
    }


    public function show(Suivi $suivi)
    {
        return view('suivis.show', compact('suivi'));
    }

    public function edit(Suivi $suivi)
    {
        $structuresFormees = StructureFormee::with('structure')->get();
        return view('suivis.edit', compact('suivi', 'structuresFormees'));
    }

    public function update(Request $request, Suivi $suivi)
    {
        // Étape 1 : Validation des données
        $validated = $request->validate([
            'structure_formee_id'   => 'required|exists:structure_formees,id',
            'date_suivi'            => 'required|date',
            'action_realisee'       => 'required|string',
            'resultat_suivi'        => 'required|string',
            'difficulte_rencontree' => 'nullable|string',
            'solution_proposee'     => 'nullable|string',
            'suggestion_proposee'   => 'nullable|string',
            'suggestion_suiveur'    => 'nullable|string',
        ]);

        // Étape 2 : Vérification métier
        $structureFormee = StructureFormee::find($validated['structure_formee_id']);

        if (!$structureFormee) {
            return back()->withInput()->with('error', 'Le projet sélectionné n’est pas valide.');
        }

        // Étape 3 : Mise à jour avec gestion d’erreur
        try {
            $suivi->update([
                'structure_formee_id'   => $validated['structure_formee_id'],
                'date_suivi'            => $validated['date_suivi'],
                'action_realisee'      => $validated['action_realisee'],
                'resultat_suivi'        => $validated['resultat_suivi'],
                'difficulte_rencontree' => $validated['difficulte_rencontree'],
                'solution_proposee'     => $validated['solution_proposee'],
                'suggestion_proposee'   => $validated['suggestion_proposee'],
                'suggestion_suiveur'    => $validated['suggestion_suiveur'],
            ]);

            return redirect()->route('suivis.index')->with('success', 'Le suivi a été mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la mise à jour. Veuillez réessayer.');
        }
    }


    public function destroy(Suivi $suivi)
    {
        $suivi->delete();
        return redirect()->route('suivis.index')->with('success', 'Suivi supprimé avec succès.');
    }
}