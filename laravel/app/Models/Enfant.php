<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enfant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'pays',
        'situation',
        'photo',
        'actif',
        'association_id',
    ];

    protected $dates = [
        'date_naissance',
        'created_at',
        'updated_at'
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }
}
