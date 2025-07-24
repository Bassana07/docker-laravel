<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_actualite',
        'nom',
        'email',
        'commentaire',
    ];

    /**
     * Les attributs qui doivent être cachés pour les tableaux ou JSON.
     *
     * @var array
     */
    protected $hidden = [
        // Aucun attribut à cacher pour le moment
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec le modèle Actualite.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function actualite()
    {
        return $this->belongsTo(Actualite::class, 'id_actualite');
    }
}
