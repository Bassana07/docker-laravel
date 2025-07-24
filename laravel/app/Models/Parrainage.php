<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parrainage extends Model
{
    use HasFactory;

    protected $fillable = [
        'enfant_id',
        'parrain_id',
        'date_debut',
        'date_fin',
        'frequence',
        'montant',
        'statut',
    ];

    protected $dates = [
        'date_debut',
        'date_fin',
        'created_at',
        'updated_at'
    ];
    // Relation avec le modèle Enfant
    public function enfant()
    {
        return $this->belongsTo(Enfant::class);
    }

    // Relation avec le modèle Parrain
    public function parrain()
    {
        return $this->belongsTo(Parrain::class);
    }
}
