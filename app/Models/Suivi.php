<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suivi extends Model
{
    use HasFactory;

    protected $fillable = [
        'structure_formee_id',
        'date_suivi',
        'action_realisee',
        'resultat_suivi',
        'difficulte_rencontree',
        'solution_proposee',
        'suggestion_proposee',
        'suggestion_suiveur',
    ];

    public function structureFormee()
    {
        return $this->belongsTo(StructureFormee::class);
    }
}