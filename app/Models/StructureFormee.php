<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StructureFormee extends Model
{
    use HasFactory;

    protected $fillable = [
        'structure_id',
        'programme',
        'type_formation',
        'annee',
        'commentaire',

        // Champs projet terrain
        'titre_projet',
        'description',
        'date_debut',
        'domaine_projet',
        'zone_intervention',
        'beneficiaires',
        'montant_projet',
        'montant_mobilise',
        'rapport_pdf',
    ];

    public function structure()
    {
        return $this->belongsTo(Structure::class);
    }

    // (optionnel) si tu veux relier le domaine à une table "domaines"
    public function domaine()
    {
        return $this->belongsTo(Domaine::class, 'domaine_projet', 'nom');
    }
}