<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\DomaineStructure;

class Structure extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom_structure',
        'acronyme',
        'type_demande',
        'categorie_juridique',
        'profil_cible',
        'date_creation',
        'pays',
        'region',
        'province',
        'adresse',
        'site_web',
        'telephone',
        'email',
        'responsable_nom',
        'responsable_fonction',
        'responsable_telephone',
        'responsable_email',
        'objectifs',
        'mission',
        'vision',
        'zone_intervention',
        'partenaires',
        'exp_mobilisation_ressources',
        'exp_mobilisation_soutien',
        'autre_experiences',
        'attentes',
    ];

    // 🔁 Relation : une structure appartient à un utilisateur
    public function domaines_structure()
    {
        return $this->hasMany(DomaineStructure::class);
    }

    public function projets_structure()
    {
        return $this->hasMany(Projet::class);
    }

    public function formations()
    {
        return $this->hasMany(StructureFormee::class);
    }
}