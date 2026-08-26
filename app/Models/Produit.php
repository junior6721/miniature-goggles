<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom', 'reference', 'code_barre', 'description',
        'prix_achat', 'prix_vente', 'tax_group',
        'quantite_stock', 'stock_minimum',
        'unite', 'categorie_id', 'actif',
    ];

    protected $casts = ['actif' => 'boolean'];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }

    public function enRuptureDeStock(): bool
    {
        return $this->quantite_stock <= $this->stock_minimum;
    }

    /**
     * Taux de TVA selon le regime fiscal
     * A = Exonere (0%), B = Taxable (18%), C = Taux reduit (9%), D = Autre
     */
    public function getTauxTvaAttribute(): float
    {
        return match ($this->tax_group) {
            'A' => 0.0,
            'B' => 18.0,
            'C' => 9.0,
            default => 0.0,
        };
    }

    public function getTaxGroupLabelAttribute(): string
    {
        return match ($this->tax_group) {
            'A' => 'A - Exonéré',
            'B' => 'B - Taxable 18%',
            'C' => 'C - Taux réduit 9%',
            'D' => 'D - Autre',
            default => $this->tax_group,
        };
    }
}
