<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FiscalCertification extends Model
{
    protected $fillable = [
        'facture_id', 'nim', 'numero_officiel', 'counters',
        'qr_code_data', 'signature', 'raw_response',
        'statut', 'erreur', 'tentatives',
    ];

    protected $casts = [
        'counters' => 'array',
        'raw_response' => 'array',
    ];

    public function facture(): BelongsTo
    {
        return $this->belongsTo(Facture::class);
    }

    public function estReussie(): bool
    {
        return $this->statut === 'succes';
    }

    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            'en_attente' => 'En attente',
            'succes' => 'Succès',
            'echec' => 'Échec',
            default => $this->statut,
        };
    }
}
