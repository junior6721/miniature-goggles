<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = [
        'societe', 'ifu', 'contact', 'telephone', 'email', 'adresse', 'actif',
    ];

    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
}
