<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DomaineStructure extends Model
{
    use HasFactory;

    protected $table = 'domainestructures'; // Précise le nom de la table si besoin

    protected $fillable = [
        'structure_id',
        'nom_domaine',
        'description_domaine',
    ];

    // Relation : un domaine appartient à une structure
    public function structure()
    {
        return $this->belongsTo(Structure::class);
    }
}
