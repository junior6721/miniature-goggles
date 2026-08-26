<?php

namespace App\Services;

use App\Models\Facture;
use App\Models\FiscalCertification;
use App\Models\Parametre;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmecefService
{
    private string $baseUrl;

    private string $token;

    private string $nim;

    public function __construct()
    {
        $env = config('services.emcf.env', 'sandbox');
        $this->baseUrl = $env === 'production'
            ? config('services.emcf.prod_url')
            : config('services.emcf.sandbox_url');
        $this->token = config('services.emcf.api_token');
        $this->nim = config('services.emcf.nim');
    }

    /**
     * Formate le payload JSON pour l'API e-MECeF
     */
    public function buildPayload(Facture $facture): array
    {
        $parametres = Parametre::instance();
        $commande = $facture->commande;
        $tiers = $commande->tiers;

        $items = [];
        foreach ($commande->lignes as $ligne) {
            $produit = $ligne->produit;
            $ligne_ht = $ligne->quantite * $ligne->prix_unitaire;
            $taux_tva = $produit->taux_tva;

            $items[] = [
                'itemNo' => count($items) + 1,
                'designation' => $produit->nom,
                'quantity' => $ligne->quantite,
                'unitPrice' => (float) $ligne->prix_unitaire,
                'totalAmount' => (float) $ligne_ht,
                'taxRate' => (float) $taux_tva,
                'taxGroup' => $produit->tax_group,
                'codeBarre' => $produit->code_barre ?? null,
            ];
        }

        $taxDetails = $facture->tax_details ?? [];

        return [
            'invoice' => [
                'invoiceNumber' => $facture->numero,
                'invoiceDate' => $facture->date_facture->format('Y-m-d'),
                'dueDate' => $facture->date_facture->format('Y-m-d'),
                'supplier' => [
                    'ifu' => $parametres->ifu,
                    'businessName' => $parametres->nom_societe,
                    'address' => $parametres->adresse,
                    'phone' => $parametres->telephone,
                    'email' => $parametres->email,
                ],
                'customer' => [
                    'ifu' => $facture->client_ifu ?? $tiers?->ifu ?? null,
                    'businessName' => $tiers?->societe ?? $tiers?->contact ?? 'Client comptoir',
                    'address' => $tiers?->adresse ?? null,
                    'phone' => $tiers?->telephone ?? null,
                    'email' => $tiers?->email ?? null,
                ],
                'items' => $items,
                'totalAmount' => (float) $facture->total_ttc,
                'totalNetAmount' => (float) $facture->total_ht,
                'totalTaxAmount' => (float) ($facture->total_ttc - $facture->total_ht),
                'taxDetails' => array_map(fn ($t) => [
                    'taxGroup' => $t['regime'],
                    'taxRate' => (float) $t['taux'],
                    'taxAmount' => (float) $t['montant'],
                    'netAmount' => (float) $t['base_ht'],
                ], $taxDetails),
                'invoiceType' => 'SALE',
                'currency' => 'XOF',
            ],
            'nim' => $this->nim,
        ];
    }

    /**
     * Soumet une facture à l'API e-MECeF pour certification
     */
    public function soumettre(Facture $facture): array
    {
        $payload = $this->buildPayload($facture);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$this->token,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->timeout(30)->post($this->baseUrl.'/api/invoice', $payload);

        if ($response->failed()) {
            Log::error('e-MECeF API error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'facture' => $facture->numero,
            ]);

            throw new \Exception('Erreur API e-MECeF: '.$response->body());
        }

        return $response->json();
    }

    /**
     * Enregistre la reponse de certification en base
     */
    public function enregistrerCertification(Facture $facture, array $response): FiscalCertification
    {
        $data = $response['data'] ?? $response;

        $certification = FiscalCertification::updateOrCreate(
            ['facture_id' => $facture->id],
            [
                'nim' => $data['nim'] ?? $this->nim,
                'numero_officiel' => $data['invoiceNumber'] ?? $data['invoiceUid'] ?? null,
                'counters' => $data['counters'] ?? null,
                'qr_code_data' => $data['qrCode'] ?? $data['qr_code'] ?? null,
                'signature' => $data['signature'] ?? null,
                'raw_response' => $response,
                'statut' => 'succes',
            ]
        );

        $facture->update(['statut_fiscal' => 'certifiee']);

        return $certification;
    }

    /**
     * Marque une certification comme echouee
     */
    public function marquerEchec(Facture $facture, string $erreur, ?array $rawResponse = null): FiscalCertification
    {
        $certification = FiscalCertification::updateOrCreate(
            ['facture_id' => $facture->id],
            [
                'statut' => 'echec',
                'erreur' => $erreur,
                'raw_response' => $rawResponse,
            ]
        );

        $facture->update(['statut_fiscal' => 'rejetee']);

        return $certification;
    }
}
