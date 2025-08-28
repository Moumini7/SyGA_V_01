<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Domaine extends Model
{
    use HasFactory;

    protected $table = 'domaines'; // Précise le nom de la table si besoin

    protected $fillable = [
        'id',
        'nom',
        'description'
    ];
}
