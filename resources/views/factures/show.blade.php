@extends('layouts.app')
@section('title', 'Facture ' . $facture->numero)
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">{{ $facture->numero }}</h2>
        <p class="text-muted mb-0">
            Générée le {{ $facture->created_at->format('d/m/Y à H:i') }}
            — Commande liée : {{ $facture->commande->numero }}
        </p>
    </div>
    <div class="d-flex gap-2">
        @if($facture->peutEtreCertifiee())
            <form action="{{ route('factures.certifier', $facture) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Soumettre cette facture à la certification DGI ?');">
                    <i class="bi bi-shield-check"></i> Certifier DGI
                </button>
            </form>
        @endif
        <a href="{{ route('factures.pdf', $facture) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-pdf"></i> Export PDF
        </a>
        <a href="{{ route('factures.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger mb-3">{{ session('error') }}</div>
@endif
@if(session('success'))
    <div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

{{-- Statut Fiscal --}}
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong><i class="bi bi-shield-lock"></i> Statut Fiscal — e-MECeF</strong>
        <span class="badge" style="background-color: {{ $facture->statut_fiscal_color }}; color: #fff; font-size: 12px;">
            {{ strtoupper($facture->statut_fiscal_label) }}
        </span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @if($facture->estCertifiee() && $facture->certification)
                <div class="col-md-3">
                    <div class="text-muted small">NIM</div>
                    <div class="fw-bold">{{ $facture->certification->nim ?? '—' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Numéro officiel</div>
                    <div class="fw-bold">{{ $facture->certification->numero_officiel ?? $facture->numero }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Compteur</div>
                    <div class="fw-bold">
                        @if($facture->certification->counters && is_array($facture->certification->counters))
                            @foreach($facture->certification->counters as $k => $v)
                                {{ $k }}: {{ $v }}@if(!$loop->last), @endif
                            @endforeach
                        @else
                            —
                        @endif
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Certifiée le</div>
                    <div class="fw-bold">{{ $facture->certification->created_at?->format('d/m/Y à H:i') }}</div>
                </div>
                @if($facture->certification->qr_code_data)
                <div class="col-md-2 mt-2">
                    <div class="text-muted small mb-1">QR Code DGI</div>
                    @if(str_starts_with($facture->certification->qr_code_data, 'data:') || str_starts_with($facture->certification->qr_code_data, 'http'))
                        <img src="{{ $facture->certification->qr_code_data }}" alt="QR Code" style="width:100px; height:100px; border:1px solid #ddd; border-radius:4px;">
                    @else
                        <img src="data:image/png;base64,{{ $facture->certification->qr_code_data }}" alt="QR Code" style="width:100px; height:100px; border:1px solid #ddd; border-radius:4px;">
                    @endif
                </div>
                @endif
            @elseif($facture->statut_fiscal === 'en_attente')
                <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                        <div class="spinner-border spinner-border-sm text-warning" role="status"></div>
                        <span>La facture est en cours de certification auprès de la DGI. Veuillez patienter...</span>
                    </div>
                </div>
            @elseif($facture->statut_fiscal === 'rejetee')
                <div class="col-12">
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        La certification a échoué. Vous pouvez réessayer en cliquant sur « Certifier DGI ».
                    </div>
                    @if($facture->certification && $facture->certification->message_erreur)
                        <div class="text-muted small mt-1">Dernière erreur : {{ $facture->certification->message_erreur }}</div>
                    @endif
                </div>
            @else
                <div class="col-12">
                    <div class="text-muted">
                        <i class="bi bi-info-circle"></i>
                        Cette facture est en brouillon. Cliquez sur « Certifier DGI » pour la soumettre à la DGI.
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-num">{{ number_format($facture->total_ht, 2, ',', ' ') }}</div>
            <div class="stat-label">Total HT</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-num">{{ number_format($facture->total_tva, 2, ',', ' ') }}</div>
            <div class="stat-label">Total TVA</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-num text-primary">{{ number_format($facture->total_ttc, 2, ',', ' ') }}</div>
            <div class="stat-label">Total TTC</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            @php
                $couleurs = [
                    'impayee'             => 'badge-sortie',
                    'partiellement_payee' => 'badge-alerte',
                    'payee'               => 'badge-ok',
                ];
            @endphp
            <span class="{{ $couleurs[$facture->statut_paiement] }}" style="font-size:14px;">
                {{ $facture->statut_paiement_label }}
            </span>
            <div class="stat-label mt-1">Statut paiement</div>
        </div>
    </div>
</div>

{{-- Détail TVA par régime --}}
@if(!empty($facture->tax_details) && count($facture->tax_details) > 0)
<div class="card mb-3">
    <div class="card-header"><strong><i class="bi bi-calculator"></i> Détail TVA par régime</strong></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Régime</th>
                        <th class="text-end">Base HT</th>
                        <th class="text-end">Taux</th>
                        <th class="text-end">Montant TVA</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facture->tax_details as $tax)
                        <tr>
                            <td>
                                @if($tax['regime'] === 'A') A — Exonéré
                                @elseif($tax['regime'] === 'B') B — Taxable 18%
                                @elseif($tax['regime'] === 'C') C — Taxable 9%
                                @elseif($tax['regime'] === 'D') D — Taxable 0%
                                @else {{ $tax['regime'] }}
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($tax['base_ht'], 2, ',', ' ') }}</td>
                            <td class="text-end">{{ $tax['regime'] === 'A' ? '—' : $tax['taux'] . '%' }}</td>
                            <td class="text-end">{{ $tax['regime'] === 'A' ? 'Exonéré' : number_format($tax['montant'], 2, ',', ' ') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="row g-3">
    <!-- Détail de la commande facturée -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Tiers concerné</div>
            <div class="card-body">
            <strong>{{ $facture->commande->tiers?->societe ?: $facture->commande->tiers?->contact ?: '—' }}</strong><br>
                @if($facture->commande->tiers)
                    {{ $facture->commande->tiers->contact ?? '' }}<br>
                    @if($facture->commande->tiers->ifu)
                        <strong>IFU :</strong> {{ $facture->commande->tiers->ifu }}<br>
                    @endif
                    {{ $facture->commande->tiers->telephone ?? '' }}<br>
                    {{ $facture->commande->tiers->email ?? '' }}
                    @if($facture->commande->tiers->tax_regime)
                        <br><strong>Régime :</strong> {{ $facture->commande->tiers->tax_regime }}
                    @endif
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Détail des produits facturés</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Régime</th>
                            <th class="text-end">Prix unitaire HT</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-end">Montant HT</th>
                            <th class="text-end">TVA</th>
                            <th class="text-end">Total TTC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($facture->commande->lignes as $ligne)
                            @php
                                $produit = $ligne->produit;
                                $prixUnit = $ligne->prix_unitaire;
                                $quantite = $ligne->quantite;
                                $montantHt = $prixUnit * $quantite;
                                $taxGroup = $produit->tax_group ?? 'B';
                                $tauxTva = $produit->taux_tva ?? 18.00;
                                $tvaLigne = $taxGroup === 'A' ? 0 : $montantHt * ($tauxTva / 100);
                                $totalTtc = $montantHt + $tvaLigne;
                            @endphp
                            <tr>
                                <td>{{ $produit->nom ?? 'Produit supprimé' }}</td>
                                <td class="text-center">{{ $taxGroup }}</td>
                                <td class="text-end">{{ number_format($prixUnit, 2, ',', ' ') }}</td>
                                <td class="text-center">{{ $quantite }}</td>
                                <td class="text-end">{{ number_format($montantHt, 2, ',', ' ') }}</td>
                                <td class="text-end">{{ $taxGroup === 'A' ? 'Exonéré' : number_format($tvaLigne, 2, ',', ' ') }}</td>
                                <td class="text-end fw-bold">{{ number_format($totalTtc, 2, ',', ' ') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Paiements -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Historique des paiements</div>
            <div class="card-body">
                @forelse($facture->paiements as $paiement)
                    <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color: var(--border) !important;">
                        <div>
                            <div class="fw-semibold">{{ number_format($paiement->montant, 0, ',', ' ') }}</div>
                            <div class="text-muted small">
                                {{ $paiement->date_paiement->format('d/m/Y') }} — {{ $paiement->mode_paiement_label }}
                                @if($paiement->notes) <br>{{ $paiement->notes }} @endif
                            </div>
                        </div>
                        <form action="{{ route('paiements.destroy', $paiement) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce paiement ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted mb-0">Aucun paiement enregistré pour l'instant.</p>
                @endforelse
            </div>
        </div>

        @if($facture->reste_a_payer > 0)
            <div class="card mt-3">
                <div class="card-header">Enregistrer un paiement</div>
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger mb-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('factures.paiements.store', $facture) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Montant (reste dû : {{ number_format($facture->reste_a_payer, 0, ',', ' ') }})</label>
                            <input type="number" name="montant" class="form-control" step="0.01"
                                   max="{{ $facture->reste_a_payer }}" value="{{ $facture->reste_a_payer }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date du paiement</label>
                            <input type="date" name="date_paiement" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mode de paiement</label>
                            <select name="mode_paiement" class="form-select" required>
                                <option value="especes">Espèces</option>
                                <option value="virement">Virement</option>
                                <option value="cheque">Chèque</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes (optionnel)</label>
                            <input type="text" name="notes" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-lg"></i> Enregistrer le paiement
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-success mt-3 mb-0">
                <i class="bi bi-check-circle"></i> Cette facture est entièrement payée.
            </div>
        @endif
    </div>
</div>

@endsection
