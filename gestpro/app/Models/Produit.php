<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    // Champs que l'on peut remplir en masse (mass assignment)
    protected $fillable = ['nom', 'description', 'prix', 'quantite'];
}
