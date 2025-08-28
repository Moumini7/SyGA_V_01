<?php

namespace App\Http\Controllers;

use App\Models\Structure;
use App\Models\Domaine;
use App\Models\DomaineStructure;
use App\Models\Projet;
use App\Models\Pays;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class StructureController extends Controller
{
    public function index()
    {
        $structures = Structure::with(['projets_structure', 'domaines_structure'])->latest()->get();
        return view('structure.index', compact('structures'));
    }

    public function show($id)
    {
        $structure = Structure::with(['projets_structure', 'domaines_structure'])->findOrFail($id);
        //dd($structure->domaines_structure);
        return view('structure.show', compact('structure'));
    }

    public function create()
    {
        $pays = Pays::all();
        //dd($pays);
        return view('structure.create', compact('pays'));
    }

    public function stored(Request $request)
    {
        $validated = $request->validate([
            'nom_structure' => 'required|string|max:50',
            'acronyme' => 'nullable|string|max:50',
            'type_demande' => 'nullable|string|max:50',
            'categorie_juridique' => 'nullable|string|max:50',
            'profil_cible' => 'nullable|string|max:50',
            'date_creation' => 'nullable|date',
            'pays' => 'required|string|max:50',
            'region' => 'nullable|string|max:50',
            'adresse' => 'nullable|string|max:50',
            'site_web' => 'nullable|url|max:50',
            'telephone' => 'required|string|max:50',
            'email' => 'required|email|max:50',
            'responsable_nom' => 'required|string|max:50',
            'responsable_fonction' => 'nullable|string|max:50',
            'responsable_telephone' => 'nullable|string|max:50',
            'responsable_email' => 'nullable|email|max:50',
            'objectifs' => 'nullable|string',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
            'zone_intervention' => 'required|in:Rurale,Nationale,Internationale',
            'partenaires' => 'nullable|string',
            'exp_mobilisation_ressources' => 'nullable|string',
            'exp_mobilisation_soutien' => 'nullable|string',
            'autre_experiences' => 'nullable|string',
            'attentes' => 'nullable|string',

            'domaines' => 'nullable|array',
            'domaines.*' => 'required|string|max:50',

            'projets' => 'nullable|array',
            'projets.*.type' => 'required|string|in:Realise,En cours,A venir',
            'projets.*.titre' => 'required|string|max:50',
            'projets.*.description' => 'nullable|string',
        ]);
        dd($validated);
        $structure = Structure::create(array_merge(
            $request->except('domaines', 'projets'),
            ['user_id' => Auth::id()]
        ));

        if ($request->filled('domaines')) {
            foreach ($request->domaines as $nomDomaine) {
                DomaineStructure::create([
                    'structure_id' => $structure->id,
                    'nom_domaine' => $nomDomaine,
                ]);
            }
        }

        if ($request->filled('projets')) {
            foreach ($request->projets as $projet) {
                Projet::create([
                    'structure_id' => $structure->id,
                    'type' => $projet['type'],
                    'titre' => $projet['titre'],
                    'description' => $projet['description'] ?? null,
                ]);
            }
        }

        return redirect()->route('structures.index')->with('success', 'Structure enregistrée avec succès.');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom_structure' => 'required|string|max:50',
                'acronyme' => 'nullable|string|max:50',
                'type_demande' => 'nullable|string|max:50',
                'categorie_juridique' => 'nullable|string|max:50',
                'profil_cible' => 'nullable|string|max:50',
                'date_creation' => 'nullable|date',
                'pays' => 'required|string|max:50',
                'region' => 'nullable|string|max:50',
                'province' => 'nullable|string|max:50',
                'adresse' => 'nullable|string|max:50',
                'site_web' => 'nullable|string|regex:/^(https?:\/\/)?([\w\-]+\.)+[a-z]{2,6}(\/\S*)?$/i|max:50',
                'telephone' => 'nullable|string|max:50',
                'email' => 'required|email|max:50',
                'responsable_nom' => 'nullable|string|max:50',
                'responsable_fonction' => 'nullable|string|max:50',
                'responsable_telephone' => 'nullable|string|max:50',
                'responsable_email' => 'nullable|email|max:50',
                'objectifs' => 'nullable|string',
                'mission' => 'nullable|string',
                'vision' => 'nullable|string',
                'zone_intervention' => 'required|in:Rurale,Nationale,Internationale',
                'partenaires' => 'nullable|string',
                'exp_mobilisation_ressources' => 'nullable|string',
                'exp_mobilisation_soutien' => 'nullable|string',
                'autre_experiences' => 'nullable|string',
                'attentes' => 'nullable|string',
                'recepisse' => 'nullable|file|mimes:pdf|max:2048',
                'domaines' => 'array',
                'projets' => 'nullable|array',
                'projets.*.type' => 'required_with:projets|string|max:100',
                'projets.*.titre' => 'required_with:projets|string|max:1000',
                'projets.*.description' => 'nullable|string',
                'projets.*.rapport' => 'nullable|file|mimes:pdf|max:2048', // Validation pour le fichier de rapport

            ]);


            $structure = new Structure();
            $validated['user_id'] = auth()->id();


            if ($request->hasFile('recepisse')) {
                $path = $request->file('recepisse')->store('recepisses', 'public');
                $structure->recepisse = $path;
            }


            $structure->fill($validated);
            $structure->save();

            // dd($request->input('domaines'));
            //Enregistrement des domaines d'intervention
            if (!empty($request->input('domaines'))) {
                foreach ($request->input('domaines') as $nomDomaine) {
                    DomaineStructure::create([
                        'structure_id' => $structure->id,
                        'nom_domaine' => $nomDomaine, // On suppose que tu as cette variable en main
                    ]);
                }
            }


            // Enregistrement des projets liés à la structure
            // Enregistrement des projets liés à la structure
            if ($request->has('projets')) {
                foreach ($request->input('projets') as $index => $projet) {
                    $rapportPath = null;

                    // Vérifie s’il y a un fichier PDF pour ce projet
                    if ($request->hasFile("projets.$index.rapport")) {
                        $rapportPath = $request->file("projets.$index.rapport")->store("rapports", "public");
                    }

                    Projet::create([
                        'structure_id' => $structure->id,
                        'type' => $projet['type'],
                        'titre' => $projet['titre'],
                        'description' => $projet['description'] ?? null,
                        'rapport' => $rapportPath, // ✅ Champ à ajouter dans ta table
                    ]);
                }
            }


            return redirect()->route('structures.create')->with('success', 'Structure enregistrée avec succès.');
        } catch (\Throwable $e) {
            // Gérer les exceptions de validation ou autres erreurs

            return back()->withInput()->with('error', 'Une erreur inattendue est survenue. Veuillez réessayer.' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $structure = Structure::with(['projets_structure', 'domaines_structure'])->findOrFail($id);
        $domaines = Domaine::all(); // pour remplir le menu déroulant
        //dd($structure->domaines_structure);
        $pays = Pays::all();
        return view('structure.edit', ['structure' => $structure, 'domaines' => $domaines, 'pays' => $pays]);
    }


    public function update(Request $request, Structure $structure)
    {
        $validated = $request->validate([
            'nom_structure' => 'required|string|max:50',
            'acronyme' => 'nullable|string|max:50',
            'type_demande' => 'nullable|string|max:50',
            'categorie_juridique' => 'nullable|string|max:50',
            'profil_cible' => 'nullable|string|max:50',
            'date_creation' => 'nullable|date',
            'pays' => 'required|string|max:50',
            'region' => 'nullable|string|max:50',
            'province' => 'nullable|string|max:50',
            'adresse' => 'nullable|string|max:50',
            'site_web' => 'nullable|url|max:50',
            'telephone' => 'required|string|max:50',
            'email' => 'required|email|max:50',
            'responsable_nom' => 'required|string|max:50',
            'responsable_fonction' => 'nullable|string|max:50',
            'responsable_telephone' => 'nullable|string|max:50',
            'responsable_email' => 'nullable|email|max:50',
            'objectifs' => 'nullable|string',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
            'zone_intervention' => 'required|in:Rurale,Nationale,Internationale',
            'partenaires' => 'nullable|string',
            'exp_mobilisation_ressources' => 'nullable|string',
            'exp_mobilisation_soutien' => 'nullable|string',
            'autre_experiences' => 'nullable|string',
            'attentes' => 'nullable|string',

            'domaines' => 'nullable|array',
            'domaines.*' => 'required|string|max:50',

            'projets' => 'nullable|array',
            'projets.*.type' => 'required|string|in:Realise,En cours,A venir',
            'projets.*.titre' => 'required|string|max:50',
            'projets.*.description' => 'nullable|string',
            'projets.*.rapport' => 'nullable|file|mimes:pdf|max:2048',

            'recepisse' => 'nullable|file|mimes:pdf|max:2048', // Ajout validation fichier

        ]);

        try {
            DB::beginTransaction();

            // 📁 Si un nouveau récépissé est uploadé
            if ($request->hasFile('recepisse')) {
                // Supprimer l'ancien fichier si existant
                if ($structure->recepisse && Storage::disk('public')->exists($structure->recepisse)) {
                    Storage::disk('public')->delete($structure->recepisse);
                }

                // Stocker le nouveau récépissé
                $path = $request->file('recepisse')->store('recepisses', 'public');
                $structure->recepisse = $path;
            }

            // 🛠 Mise à jour des données principales (hors domaines et projets)
            $structure->update($request->except('domaines', 'projets', 'recepisse'));

            // 🔁 Domaines
            DomaineStructure::where('structure_id', $structure->id)->delete();
            if ($request->filled('domaines')) {
                foreach ($request->domaines as $nomDomaine) {
                    DomaineStructure::create([
                        'structure_id' => $structure->id,
                        'nom_domaine' => $nomDomaine,
                    ]);
                }
            }

            // 🔁 Projets
            // Supprimer les projets existants
            Projet::where('structure_id', $structure->id)->delete();

            if ($request->filled('projets')) {
                foreach ($request->projets as $index => $projet) {
                    $rapportPath = null;

                    // Vérifie si un rapport a été joint pour ce projet
                    if ($request->hasFile("projets.$index.rapport")) {
                        $rapportPath = $request->file("projets.$index.rapport")->store("rapports", "public");
                    }

                    Projet::create([
                        'structure_id' => $structure->id,
                        'type' => $projet['type'],
                        'titre' => $projet['titre'],
                        'description' => $projet['description'] ?? null,
                        'rapport' => $rapportPath, // ⚠️ Nécessite la colonne "rapport" dans la table projets
                    ]);
                }
            }


            DB::commit();

            return redirect()->route('structures.index')->with('success', 'Structure mise à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour. Veuillez réessayer. ' . $e->getMessage()]);
        }
    }


    public function destroy(Structure $structure)
    {
        DomaineStructure::where('structure_id', $structure->id)->delete();
        Projet::where('structure_id', $structure->id)->delete();
        //$structure->delete();

        return redirect()->route('structures.index')->with('success', 'Structure supprimée.');
    }
}