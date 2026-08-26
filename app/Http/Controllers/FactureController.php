<?php

namespace App\Http\Controllers;

use App\Jobs\CertifyFactureJob;
use App\Http\Requests\StorePaiementRequest;
use App\Models\Commande;
use App\Models\Facture;
use App\Models\Paiement;
use App\Models\Parametre;
use App\Services\QRCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $query = Facture::with(['commande.fournisseur', 'commande.client', 'paiements', 'certification']);

        if ($request->statut_fiscal) {
            $query->where('statut_fiscal', $request->statut_fiscal);
        }

        $factures = $query->latest()->get();

        if ($request->statut) {
            $factures = $factures->filter(fn ($f) => $f->statut_paiement === $request->statut);
        }

        $page = $request->get('page', 1);
        $perPage = 15;
        $factures = new \Illuminate\Pagination\LengthAwarePaginator(
            $factures->forPage($page, $perPage),
            $factures->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('factures.index', compact('factures'));
    }

    /**
     * Genere une facture a partir d'une commande "Recue/Livree"
     */
    public function generer(Commande $commande)
    {
        if ($commande->statut !== 'recue_livree') {
            return redirect()->back()->with('error', 'Seule une commande Recue/Livree peut etre facturee.');
        }

        if ($commande->facture()->exists()) {
            return redirect()->route('factures.show', $commande->facture)
                ->with('error', 'Cette commande a deja une facture.');
        }

        $facture = Facture::create([
            'numero' => $this->genererNumero(),
            'commande_id' => $commande->id,
            'montant_total' => $commande->total,
            'date_facture' => now(),
            'user_id' => auth()->id(),
            'statut_fiscal' => 'brouillon',
            'client_ifu' => $commande->client?->ifu,
        ]);

        $facture->calculerTotaux();

        return redirect()->route('factures.show', $facture)->with('success', 'Facture generee avec succes !');
    }

    public function show(Facture $facture)
    {
        $facture->load([
            'commande.fournisseur', 'commande.client',
            'commande.lignes.produit', 'paiements.user',
            'certification',
        ]);

        return view('factures.show', compact('facture'));
    }

    /**
     * Soumet la facture a l'API e-MECeF pour certification fiscale
     */
    public function certifier(Facture $facture)
    {
        if ($facture->statut_fiscal === 'certifiee') {
            return redirect()->back()->with('error', 'Cette facture est deja certifiee.');
        }

        $facture->update(['statut_fiscal' => 'en_attente']);

        CertifyFactureJob::dispatch($facture);

        return redirect()->route('factures.show', $facture)
            ->with('success', 'Facture soumise pour certification. Le traitement est en cours.');
    }

    public function ajouterPaiement(StorePaiementRequest $request, Facture $facture)
    {
        Paiement::create([
            'facture_id' => $facture->id,
            'montant' => $request->validated('montant'),
            'date_paiement' => $request->validated('date_paiement'),
            'mode_paiement' => $request->validated('mode_paiement'),
            'notes' => $request->validated('notes'),
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Paiement enregistre !');
    }

    public function supprimerPaiement(Paiement $paiement)
    {
        $facture = $paiement->facture;
        $paiement->delete();

        return redirect()->route('factures.show', $facture)->with('success', 'Paiement supprime !');
    }

    public function pdf(Facture $facture)
    {
        $facture->load([
            'commande.fournisseur', 'commande.client',
            'commande.lignes.produit', 'paiements',
            'certification',
        ]);

        $parametres = Parametre::instance();

        $qrCodeData = $this->genererQrCode("FACTURE:{$facture->numero}|MONTANT:{$facture->total_ttc}|DATE:{$facture->date_facture->format('Y-m-d')}");

        $pdf = Pdf::loadView('pdf.facture', compact('facture', 'parametres', 'qrCodeData'))->setPaper('a4', 'portrait');

        return $pdf->download('facture-'.$facture->numero.'.pdf');
    }

    private function genererQrCode(string $contenu): string
    {
        try {
            return (new QRCodeService())->generate($contenu);
        } catch (\Exception $e) {
            return '';
        }
    }

    private function genererNumero(): string
    {
        $annee = now()->year;
        $dernier = Facture::whereYear('created_at', $annee)->count();
        $prochain = $dernier + 1;

        return sprintf('FACT-%d-%04d', $annee, $prochain);
    }
}
