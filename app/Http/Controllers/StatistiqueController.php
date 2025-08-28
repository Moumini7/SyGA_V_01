<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Structure;
use App\Models\DomaineStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{

    /**
     * Applique le middleware auth pour sécuriser le tableau de bord.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affiche les statistiques du tableau de bord.
     */
    public function index()
    {
        // Statistiques globales
        $nombreStructures = Structure::count();
        $tauxCompletion = Structure::whereNotNull('vision')->count(); // Peut être amélioré en vérifiant plusieurs champs
        $totalUsersToday = User::whereDate('created_at', today())->count();
        $totalDomaines = DomaineStructure::distinct('nom_domaine')->count();

        // Statistiques par attributs simples
        $parPays = Structure::select('pays', DB::raw('COUNT(*) as total'))
            ->groupBy('pays')
            ->get();

        $parZone = Structure::select('zone_intervention', DB::raw('COUNT(*) as total'))
            ->groupBy('zone_intervention')
            ->get();

        $parRegion = Structure::select('region', DB::raw('COUNT(*) as total'))
            ->groupBy('region')
            ->get();

        $parProvince = Structure::select('province', DB::raw('COUNT(*) as total'))
            ->groupBy('province')
            ->get();

        $parCategorieJuridique = Structure::select('categorie_juridique', DB::raw('COUNT(*) as total'))
            ->groupBy('categorie_juridique')
            ->get();

        $parTypeDemande = Structure::select('type_demande', DB::raw('COUNT(*) as total'))
            ->groupBy('type_demande')
            ->get();

        $parProfil = Structure::select('profil_cible', DB::raw('COUNT(*) as total'))
            ->groupBy('profil_cible')
            ->get();

        // Statistiques via table pivot "domainestructures"
        $parDomaine = DB::table('domainestructures')
            ->select('nom_domaine', DB::raw('COUNT(*) as total'))
            ->groupBy('nom_domaine')
            ->get();

        $structures = Structure::with(['projets_structure', 'domaines_structure'])->get();


        $regions = [
            ['name' => 'Centre', 'lat' => 12.3714, 'lng' => -1.5197],
            ['name' => 'Hauts-Bassins', 'lat' => 11.1, 'lng' => -4.3],
            ['name' => 'Nord', 'lat' => 13.6, 'lng' => -2.4],
            // Ajoute les autres régions
        ];

        foreach ($regions as &$region) {
            $region['total'] = Structure::where('region', $region['name'])->count();
        }

        $nombrePays = Structure::distinct('pays')->count('pays');

        $totalprofil = DB::table('structures')
            ->select('profil_cible')
            ->distinct()
            ->count();


        // Retourner toutes les données à la vue
        return view('stats.index', compact(
            'nombreStructures',
            'tauxCompletion',
            'totalUsersToday',
            'totalDomaines',
            'parPays',
            'parZone',
            'parRegion',
            'parProvince',
            'parCategorieJuridique',
            'parTypeDemande',
            'parProfil',
            'parDomaine',
            'structures',
            'regions',
            'nombrePays',
            'totalprofil',
        ));
    }
}