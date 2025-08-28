<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Histoire extends Model
{
    use HasFactory;

    /**
     * Les attributs que l'on peut remplir en masse (mass assignable).
     */
    protected $fillable = [
        'titre',
        'auteur',
        'contenu',
        'photo',
        'statut',
    ];

    /**
     * Retourne true si l'histoire est publiée.
     */
    public function estPubliee()
    {
        return $this->statut === 'publie';
    }

    /**
     * Retourne une version courte du contenu.
     */
    public function extrait($longueur = 100)
    {
        return strlen($this->contenu) > $longueur
            ? substr($this->contenu, 0, $longueur) . '...'
            : $this->contenu;
    }
}