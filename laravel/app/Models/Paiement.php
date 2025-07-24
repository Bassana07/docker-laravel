<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'parrainage_id',
        'date_paiement',
        'montant',
        'methode',
        'statut',
    ];

    // Relation avec le modèle Parrainage
    public function parrainage()
    {
        return $this->belongsTo(Parrainage::class);
    }
}

