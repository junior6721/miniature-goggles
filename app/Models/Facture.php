<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Facture extends Model
{
    use HasFactory;
    protected $fillable = [
        'numero', 'commande_id', 'montant_total',
        'total_ht', 'total_ttc', 'tax_details',
        'statut_fiscal', 'client_ifu',
        'date_facture', 'user_id',
    ];

    protected $casts = [
        'date_facture' => 'date',
        'tax_details' => 'array',
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function certification(): HasOne
    {
        return $this->hasOne(FiscalCertification::class);
    }

    public function getMontantPayeAttribute()
    {
        return $this->paiements->sum('montant');
    }

    public function getResteAPayerAttribute()
    {
        return $this->montant_total - $this->montant_paye;
    }

    public function getStatutPaiementAttribute()
    {
        if ($this->montant_paye <= 0) {
            return 'impayee';
        }
        if ($this->montant_paye >= $this->montant_total) {
            return 'payee';
        }

        return 'partiellement_payee';
    }

    public function getStatutPaiementLabelAttribute()
    {
        return match ($this->statut_paiement) {
            'impayee' => 'Impayée',
            'partiellement_payee' => 'Partiellement payée',
            'payee' => 'Payée',
        };
    }

    public function getStatutFiscalLabelAttribute(): string
    {
        return match ($this->statut_fiscal) {
            'brouillon' => 'Brouillon',
            'en_attente' => 'En attente de certification',
            'certifiee' => 'Certifiée DGI',
            'rejetee' => 'Rejetée par la DGI',
            'annulee' => 'Annulée',
            default => $this->statut_fiscal,
        };
    }

    public function getStatutFiscalColorAttribute(): string
    {
        return match ($this->statut_fiscal) {
            'brouillon' => '#6c757d',
            'en_attente' => '#ffc107',
            'certifiee' => '#198754',
            'rejetee' => '#dc3545',
            'annulee' => '#dc3545',
            default => '#6c757d',
        };
    }

    public function peutEtreCertifiee(): bool
    {
        return in_array($this->statut_fiscal, ['brouillon', 'rejetee']);
    }

    public function estCertifiee(): bool
    {
        return $this->statut_fiscal === 'certifiee';
    }

    /**
     * Calcule les totaux HT/TTC et detaille la TVA par regime
     */
    public function getMontantEnLettresAttribute(): string
    {
        return self::montantEnLettres($this->total_ttc);
    }

    public static function montantEnLettres(float $montant): string
    {
        $entier = (int) $montant;
        if ($entier === 0) return 'zéro';

        $resultat = '';
        $millions = intdiv($entier, 1000000);
        if ($millions > 0) {
            $resultat .= self::motCentaines($millions) . ' million' . ($millions > 1 ? 's' : '');
            $entier %= 1000000;
            if ($entier > 0) $resultat .= ' ';
        }

        $mille = intdiv($entier, 1000);
        if ($mille > 0) {
            $resultat .= self::motCentaines($mille) . ' mille';
            $entier %= 1000;
            if ($entier > 0) $resultat .= ' ';
        }

        if ($entier > 0) {
            $resultat .= self::motCentaines($entier);
        }

        return trim($resultat);
    }

    private static function motCentaines(int $n): string
    {
        $unites = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'];
        $dizaines = ['', 'dix', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingts', 'quatre-vingt-dix'];

        $resultat = '';
        $centaines = intdiv($n, 100);
        $n %= 100;

        if ($centaines > 0) {
            $resultat .= ($centaines === 1 ? 'cent' : $unites[$centaines] . ' cents');
            if ($n > 0) $resultat .= ' ';
        }

        if ($n > 0) {
            if ($n < 20) {
                $resultat .= $unites[$n];
            } else {
                $dz = intdiv($n, 10);
                $un = $n % 10;
                if ($dz === 7 || $dz === 9) {
                    $resultat .= $dizaines[$dz];
                    if ($un > 0) $resultat .= '-' . $unites[$un + 10];
                } else {
                    $resultat .= $dizaines[$dz];
                    if ($un > 0) $resultat .= '-' . $unites[$un];
                }
            }
        }

        return $resultat;
    }

    public function calculerTotaux(): void
    {
        $total_ht = 0;
        $tax_details = [];

        foreach ($this->commande->lignes as $ligne) {
            $produit = $ligne->produit;
            $ligne_ht = $ligne->quantite * $ligne->prix_unitaire;
            $taux_tva = $produit->taux_tva;
            $regime = $produit->tax_group;

            $total_ht += $ligne_ht;

            if (! isset($tax_details[$regime])) {
                $tax_details[$regime] = [
                    'regime' => $regime,
                    'label' => $produit->tax_group_label,
                    'base_ht' => 0,
                    'taux' => $taux_tva,
                    'montant' => 0,
                ];
            }

            $tax_details[$regime]['base_ht'] += $ligne_ht;
            $tax_details[$regime]['montant'] += $ligne_ht * ($taux_tva / 100);
        }

        $total_tva = array_sum(array_column($tax_details, 'montant'));

        $this->update([
            'total_ht' => $total_ht,
            'total_ttc' => $total_ht + $total_tva,
            'tax_details' => array_values($tax_details),
        ]);
    }
}
