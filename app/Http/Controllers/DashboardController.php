<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Facture;
use App\Models\Fournisseur;
use App\Models\Mouvement;
use App\Models\Produit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfDay = $now->copy()->startOfDay();
        $last30Days = $now->copy()->subDays(29);

        // ── STATS PRINCIPALES ──
        $stats = [
            'total_produits' => Produit::where('actif', true)->count(),
            'total_categories' => Categorie::count(),
            'total_clients' => Client::where('actif', true)->count(),
            'total_fournisseurs' => Fournisseur::where('actif', true)->count(),
            'ruptures' => Produit::whereColumn('quantite_stock', '<=', 'stock_minimum')->where('actif', true)->count(),
            'valeur_stock' => Produit::where('actif', true)
                ->selectRaw('SUM(quantite_stock * prix_achat) as total')
                ->value('total') ?? 0,

            // 📊 BUSINESS METRICS
            'ca_mois' => $this->getChiffreAffaires($startOfMonth, $now),
            'ca_jour' => $this->getChiffreAffaires($startOfDay, $now),
            'achats_mois' => $this->getAchats($startOfMonth, $now),
            'marge_mois' => 0, // calculé après
            'factures_impayees' => Facture::all()->whereIn('statut_paiement', ['impayee', 'partiellement_payee'])->sum('montant_total'),
            'factures_impayees_count' => Facture::all()->whereIn('statut_paiement', ['impayee', 'partiellement_payee'])->count(),
            'commandes_attente' => Commande::where('statut', 'en_attente')->count(),
            'factures_a_certifier' => Facture::whereIn('statut_fiscal', ['brouillon', 'en_attente', 'rejetee'])->count(),
        ];

        $stats['marge_mois'] = $stats['ca_mois'] - $stats['achats_mois'];

        // ── ALERTES ──
        $alertes = Produit::with('categorie')
            ->whereColumn('quantite_stock', '<=', 'stock_minimum')
            ->where('actif', true)
            ->latest()->take(5)->get();

        // ── DERNIERS MOUVEMENTS ──
        $derniers_mouvements = Mouvement::with(['produit', 'user'])
            ->latest()->take(8)->get();

        // ── GRAPHIQUE 1 : Entrées vs Sorties sur 7 jours ──
        $labels = [];
        $entrees = [];
        $sorties = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D d/m');

            $entrees[] = (int) Mouvement::where('type', 'entree')
                ->whereDate('created_at', $date->toDateString())
                ->sum('quantite');

            $sorties[] = (int) Mouvement::where('type', 'sortie')
                ->whereDate('created_at', $date->toDateString())
                ->sum('quantite');
        }

        $graphique_mouvements = [
            'labels' => $labels,
            'entrees' => $entrees,
            'sorties' => $sorties,
        ];

        // ── GRAPHIQUE 2 : Top 5 produits les plus mouvementés ──
        $top_produits = Mouvement::select('produit_id', DB::raw('SUM(quantite) as total_mouvements'))
            ->with('produit')
            ->groupBy('produit_id')
            ->orderByDesc('total_mouvements')
            ->take(5)
            ->get();

        $graphique_top = [
            'labels' => $top_produits->map(fn ($m) => $m->produit->nom ?? 'Inconnu')->toArray(),
            'data' => $top_produits->map(fn ($m) => (int) $m->total_mouvements)->toArray(),
        ];

        // ── GRAPHIQUE 3 : CA vs Achats 30 jours ──
        $ca_30j = [];
        $achats_30j = [];
        $labels_30j = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $labels_30j[] = $date->format('d/m');
            $ca_30j[] = $this->getChiffreAffaires($date->copy()->startOfDay(), $date->copy()->endOfDay());
            $achats_30j[] = $this->getAchats($date->copy()->startOfDay(), $date->copy()->endOfDay());
        }

        $graphique_ca = [
            'labels' => $labels_30j,
            'ca' => $ca_30j,
            'achats' => $achats_30j,
        ];

        // ── GRAPHIQUE 4 : Évolution valeur stock 30 jours ──
        $stock_30j = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            // Approximation : on ne stocke pas l'historique, on prend la valeur actuelle
            // Pour un vrai historique, il faudrait une table stock_historique
            $stock_30j[] = (float) $stats['valeur_stock'];
        }
        $graphique_stock = [
            'labels' => $labels_30j,
            'data' => $stock_30j,
        ];

        // ── TOP CLIENTS / FOURNISSEURS ──
        $top_clients = $this->getTopClients(5);
        $top_fournisseurs = $this->getTopFournisseurs(5);

        // ── DERNIÈRES FACTURES IMPAYÉES ──
        $factures_impayees = Facture::with(['commande.client', 'commande.fournisseur'])
            ->get()
            ->whereIn('statut_paiement', ['impayee', 'partiellement_payee'])
            ->sortByDesc('date_facture')
            ->take(5)
            ->values();

        return view('dashboard.index', compact(
            'stats',
            'alertes',
            'derniers_mouvements',
            'graphique_mouvements',
            'graphique_top',
            'graphique_ca',
            'graphique_stock',
            'top_clients',
            'top_fournisseurs',
            'factures_impayees'
        ));
    }

    private function getChiffreAffaires(Carbon $start, Carbon $end): float
    {
        return (float) Commande::where('type', 'client')
            ->where('statut', '!=', 'annulee')
            ->whereBetween('date_commande', [$start, $end])
            ->with('lignes')
            ->get()
            ->sum(fn ($c) => $c->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire));
    }

    private function getAchats(Carbon $start, Carbon $end): float
    {
        return (float) Commande::where('type', 'fournisseur')
            ->where('statut', '!=', 'annulee')
            ->whereBetween('date_commande', [$start, $end])
            ->with('lignes')
            ->get()
            ->sum(fn ($c) => $c->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire));
    }

    private function getTopClients(int $limit): array
    {
        $clients = Client::with(['commandes.lignes'])
            ->where('actif', true)
            ->get()
            ->map(function ($client) {
                $ca = $client->commandes
                    ->where('type', 'client')
                    ->where('statut', '!=', 'annulee')
                    ->sum(fn ($c) => $c->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire));
                return ['nom' => $client->societe, 'ca' => $ca];
            })
            ->sortByDesc('ca')
            ->take($limit)
            ->values()
            ->toArray();

        return [
            'labels' => array_column($clients, 'nom'),
            'data' => array_column($clients, 'ca'),
        ];
    }

    private function getTopFournisseurs(int $limit): array
    {
        $fournisseurs = Fournisseur::with(['commandes.lignes'])
            ->where('actif', true)
            ->get()
            ->map(function ($fournisseur) {
                $achats = $fournisseur->commandes
                    ->where('type', 'fournisseur')
                    ->where('statut', '!=', 'annulee')
                    ->sum(fn ($c) => $c->lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire));
                return ['nom' => $fournisseur->societe, 'achats' => $achats];
            })
            ->sortByDesc('achats')
            ->take($limit)
            ->values()
            ->toArray();

        return [
            'labels' => array_column($fournisseurs, 'nom'),
            'data' => array_column($fournisseurs, 'achats'),
        ];
    }
}
