<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Association extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'email',
        'photo',
        'description',
    ];

    // Vous pouvez ajouter des relations si nécessaires avec d'autres modèles, par exemple :
    // public function enfants() {
    //     return $this->hasMany(Enfant::class);
    // }
}
