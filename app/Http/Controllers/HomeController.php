<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Structure;
use App\Models\User;
use App\Models\DomaineStructure;
use Illuminate\Support\Facades\DB;
use App\Models\StructureFormee;
use App\Models\Programme;
use App\Models\Domaine;
use App\Models\Accompagnement;

class HomeController extends Controller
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
        $totalDomaines = Domaine::distinct('nom')->count();

        $nombreStructuresAccompagnees = StructureFormee::count();
        $nombreProgrammes = Programme::count();
        $nombreAccompagnements = Accompagnement::count();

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

        $nombrePays = Structure::distinct('pays')->count('pays');
        $nombreRegions = Structure::distinct('region')->count('region');


        // Retourner toutes les données à la vue
        return view('home', compact(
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
            'nombrePays',
            'nombreRegions',
            'nombreStructuresAccompagnees',
            'nombreProgrammes',
            'nombreAccompagnements'
        ));
    }



    public function show()
    {
        // Statistiques globales
        $nombreStructures = Structure::count();
        $tauxCompletion = Structure::whereNotNull('vision')->count(); // Peut être amélioré en vérifiant plusieurs champs
        $totalUsersToday = User::whereDate('created_at', today())->count();
        $totalDomaines = Domaine::distinct('nom')->count();

        $nombreStructuresAccompagnees = StructureFormee::count();
        $nombreProgrammes = Programme::count();
        $nombreAccompagnements = Accompagnement::count();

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

        $nombrePays = Structure::distinct('pays')->count('pays');
        $nombreRegions = Structure::distinct('region')->count('region');


        // Retourner toutes les données à la vue
        return view('home', compact(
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
            'nombrePays',
            'nombreRegions',
            'nombreStructuresAccompagnees',
            'nombreProgrammes',
            'nombreAccompagnements'
        ));
    }
}