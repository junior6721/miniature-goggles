<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1a1a2e;
            font-size: 10px;
            background: #fff;
        }

        .page { padding: 0 24px 20px; }

        /* ── HEADER ── */
        .header { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .header td { vertical-align: top; padding: 0; }
        .header .logo-zone { width: 50%; padding-top: 10px; }
        .company-name { font-size: 26px; font-weight: 900; color: #0d1b54; letter-spacing: -0.5px; }
        .company-slogan { font-size: 10px; color: #555; margin-top: 2px; font-style: italic; }
        .invoice-title-zone { width: 50%; text-align: right; padding-top: 10px; }
        .invoice-title { font-size: 30px; font-weight: 900; color: #0d1b54; letter-spacing: 1px; }
        .invoice-number {
            display: inline-block;
            background: #0d1b54;
            color: #fff;
            padding: 5px 16px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 4px;
        }

        /* ── INFOS ROW ── */
        .infos-row { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .infos-row td { vertical-align: top; padding: 8px 0; }
        .infos-left { width: 50%; padding-right: 20px; border-right: 2px solid #e8edf5; }
        .infos-right { width: 50%; padding-left: 20px; }
        .info-line { font-size: 9.5px; color: #444; line-height: 1.9; }
        .info-line .icon { color: #0d1b54; margin-right: 4px; font-weight: 700; }
        .info-right-line { font-size: 9.5px; color: #444; line-height: 1.9; }
        .info-right-label { font-weight: 700; color: #333; }

        /* ── CLIENT BOX ── */
        .client-box {
            border: 1.5px solid #e0e4ef;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 14px;
            display: table;
            width: 100%;
        }
        .client-title { font-size: 13px; font-weight: 900; color: #0d1b54; margin-bottom: 6px; text-transform: uppercase; }
        .client-detail { font-size: 9.5px; color: #444; line-height: 1.8; }
        .client-detail strong { color: #333; }

        /* ── TABLE PRODUITS ── */
        .products-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .products-table thead td {
            background: #0d1b54;
            color: #fff;
            padding: 8px 6px;
            font-weight: 700;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .products-table thead td:first-child { border-radius: 5px 0 0 5px; }
        .products-table thead td:last-child { border-radius: 0 5px 5px 0; }
        .products-table tbody tr td {
            padding: 7px 6px;
            border-bottom: 1px solid #eef1f8;
            font-size: 9.5px;
            color: #333;
            vertical-align: middle;
        }
        .products-table tbody tr:nth-child(even) td { background: #f8f9fc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .col-code { color: #0d1b54; font-weight: 700; width: 8%; }
        .col-num { width: 4%; color: #999; }
        .col-desig { width: 34%; }
        .col-qte { width: 7%; }
        .col-pu { width: 14%; }
        .col-tva { width: 8%; }
        .col-total { width: 15%; font-weight: 700; }

        /* ── BOTTOM ROW ── */
        .bottom-row { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .bottom-row td { vertical-align: top; }

        /* ── PAIEMENT ── */
        .paiement-title { font-size: 11px; font-weight: 900; color: #0d1b54; margin-bottom: 6px; }
        .paiement-detail { font-size: 9.5px; color: #444; line-height: 1.8; }

        /* ── TOTAUX ── */
        .totals-box {
            border: 1.5px solid #e0e4ef;
            border-radius: 8px;
            padding: 12px 16px;
        }
        .totals-line { font-size: 10px; color: #444; line-height: 2; display: table; width: 100%; }
        .totals-label { display: table-cell; text-align: left; }
        .totals-value { display: table-cell; text-align: right; font-weight: 600; }
        .totals-line.total-ttc {
            border-top: 2px solid #0d1b54;
            margin-top: 4px;
            padding-top: 6px;
        }
        .totals-line.total-ttc .totals-label { font-size: 12px; font-weight: 900; color: #0d1b54; }
        .totals-line.total-ttc .totals-value { font-size: 14px; font-weight: 900; color: #0d1b54; }

        /* ── MONTANT EN LETTRES ── */
        .lettres-bar {
            background: #f0f2f8;
            border-radius: 6px;
            padding: 10px 16px;
            font-size: 9.5px;
            color: #333;
            margin-bottom: 14px;
        }
        .lettres-bar strong { color: #0d1b54; }

        /* ── FISCAL / QR / SIGNATURE ── */
        .fiscal-row { width: 100%; border-collapse: collapse; margin-bottom: 14px; border: 1.5px solid #e0e4ef; border-radius: 8px; }
        .fiscal-row td { vertical-align: top; padding: 10px 12px; }
        .fiscal-col { width: 33.33%; }
        .fiscal-col-center { width: 33.34%; border-left: 1px solid #e0e4ef; border-right: 1px solid #e0e4ef; }
        .fiscal-title { font-size: 9px; font-weight: 900; color: #0d1b54; text-transform: uppercase; margin-bottom: 6px; text-align: center; }
        .fiscal-detail { font-size: 8.5px; color: #444; line-height: 1.7; }
        .fiscal-detail strong { color: #333; }
        .fiscal-qr { text-align: center; }
        .fiscal-qr img { width: 90px; height: 90px; }
        .fiscal-sig { text-align: center; }
        .fiscal-sig .dgi-stamp { font-size: 8px; color: #0d1b54; font-weight: 700; border: 2px solid #0d1b54; border-radius: 50%; width: 80px; height: 80px; line-height: 1.2; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 4px; }
        .statut-badge { display: inline-block; background: #198754; color: #fff; padding: 2px 8px; border-radius: 3px; font-size: 8px; font-weight: 700; margin-top: 4px; }
        .statut-badge.echec { background: #dc3545; }
        .statut-badge.attente { background: #ffc107; color: #333; }

        /* ── CONDITIONS ── */
        .conditions-box { border: 1.5px solid #e0e4ef; border-radius: 8px; padding: 10px 16px; margin-bottom: 14px; }
        .conditions-title { font-size: 10px; font-weight: 900; color: #0d1b54; margin-bottom: 4px; }
        .conditions-text { font-size: 8.5px; color: #666; line-height: 1.6; }
        .merci-zone { text-align: right; }
        .merci-text { font-size: 18px; color: #0d1b54; font-style: italic; font-weight: 700; }
        .merci-sub { font-size: 8.5px; color: #888; }

        /* ── FOOTER ── */
        .footer-band {
            background: #0d1b54;
            color: #fff;
            padding: 10px 24px;
            font-size: 8px;
            width: 100vw;
            margin-left: -24px;
        }
        .footer-inner { width: 100%; border-collapse: collapse; }
        .footer-inner td { color: rgba(255,255,255,0.85); font-size: 8px; vertical-align: middle; }
        .footer-inner .right { text-align: right; }
    </style>
</head>
<body>
<div class="page">

    <!-- ═══ EN-TÊTE ═══ -->
    <table class="header">
        <tr>
            <td class="logo-zone">
                @if($parametres->logo && file_exists(storage_path('app/public/' . $parametres->logo)))
                    @php
                        $logoData = base64_encode(file_get_contents(storage_path('app/public/' . $parametres->logo)));
                        $logoMime = mime_content_type(storage_path('app/public/' . $parametres->logo));
                    @endphp
                    <img src="data:{{ $logoMime }};base64,{{ $logoData }}" style="max-height:50px; max-width:180px; display:block; margin-bottom:4px; border:none;">
                @endif
                <div class="company-name">{{ strtoupper($parametres->nom_societe) }}</div>
                @if($parametres->slogan)
                    <div class="company-slogan">{{ $parametres->slogan }}</div>
                @endif
            </td>
            <td class="invoice-title-zone">
                <div class="invoice-title">FACTURE</div>
                <div class="invoice-number">N° {{ $facture->numero }}</div>
            </td>
        </tr>
    </table>

    <!-- ═══ INFOS SOCIÉTÉ / INFOS FACTURE ═══ -->
    <table class="infos-row">
        <tr>
            <td class="infos-left">
                <div class="info-line"><span class="icon">&#9878;</span> {{ $parametres->nom_societe }}</div>
                @if($parametres->adresse)<div class="info-line"><span class="icon">&#9906;</span> {{ $parametres->adresse }}</div>@endif
                @if($parametres->telephone)<div class="info-line"><span class="icon">&#9743;</span> {{ $parametres->telephone }}</div>@endif
                @if($parametres->email)<div class="info-line"><span class="icon">&#9993;</span> {{ $parametres->email }}</div>@endif
                @if($parametres->ifu)<div class="info-line"><span class="icon">&#9632;</span> IFU : {{ $parametres->ifu }}</div>@endif
                @if($parametres->compte_bancaire)<div class="info-line"><span class="icon">&#9733;</span> Compte Bancaire : {{ $parametres->compte_bancaire }}</div>@endif
            </td>
            <td class="infos-right">
                <div class="info-right-line"><span class="info-right-label">Date :</span> {{ $facture->date_facture->format('d / m / Y') }}</div>
                <div class="info-right-line"><span class="info-right-label">Heure :</span> {{ $facture->created_at->format('H:i') }}</div>
                @if($facture->user)
                    <div class="info-right-line"><span class="info-right-label">Caissier :</span> {{ $facture->user->name }}</div>
                @endif
                @php
                    $dernierPaiement = $facture->paiements->last();
                @endphp
                @if($dernierPaiement)
                    <div class="info-right-line"><span class="info-right-label">Mode :</span> {{ $dernierPaiement->mode_paiement_label }}</div>
                @endif
            </td>
        </tr>
    </table>

    <!-- ═══ BLOC CLIENT ═══ -->
    <div class="client-box">
        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="width:80%; vertical-align:top;">
                    <div class="client-title">Client</div>
                    <div class="client-detail">
                        <strong>Nom :</strong> {{ $facture->commande->tiers?->societe ?: $facture->commande->tiers?->contact ?: 'Client Anonyme' }}<br>
                        @if($facture->commande->tiers?->telephone)
                            <strong>Téléphone :</strong> {{ $facture->commande->tiers->telephone }}<br>
                        @endif
                        @if($facture->client_ifu || $facture->commande->client?->ifu)
                            <strong>IFU :</strong> {{ $facture->client_ifu ?? $facture->commande->client->ifu }}<br>
                        @endif
                        @if($facture->commande->tiers?->adresse)
                            <strong>Adresse :</strong> {{ $facture->commande->tiers->adresse }}
                        @endif
                    </div>
                </td>
                <td style="width:20%; text-align:right; vertical-align:middle;">
                    <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="30" cy="22" r="12" stroke="#0d1b54" stroke-width="2" fill="none"/>
                        <path d="M8 55 C8 40 22 34 30 34 C38 34 52 40 52 55" stroke="#0d1b54" stroke-width="2" fill="none"/>
                    </svg>
                </td>
            </tr>
        </table>
    </div>

    <!-- ═══ TABLEAU PRODUITS ═══ -->
    <table class="products-table">
        <thead>
            <tr>
                <td class="col-num text-center">#</td>
                <td class="col-code">CODE</td>
                <td class="col-desig">DÉSIGNATION</td>
                <td class="col-qte text-center">QTÉ</td>
                <td class="col-pu text-right">PU (FCFA)</td>
                <td class="col-tva text-center">TVA</td>
                <td class="col-total text-right">TOTAL (FCFA)</td>
            </tr>
        </thead>
        <tbody>
            @foreach($facture->commande->lignes as $index => $ligne)
                @php
                    $produit = $ligne->produit;
                    $ligne_ht = $ligne->quantite * $ligne->prix_unitaire;
                    $taux_tva = $produit->taux_tva;
                    $tva_label = $taux_tva > 0 ? number_format($taux_tva, 0, ',', ' ') . ' %' : 'Exonéré';
                @endphp
                <tr>
                    <td class="col-num text-center" style="color:#999;">{{ $index + 1 }}</td>
                    <td class="col-code">{{ $produit->reference ?? '—' }}</td>
                    <td class="col-desig">{{ $produit->nom ?? 'Produit supprimé' }}</td>
                    <td class="col-qte text-center">{{ $ligne->quantite }}</td>
                    <td class="col-pu text-right">{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }}</td>
                    <td class="col-tva text-center">{{ $tva_label }}</td>
                    <td class="col-total text-right">{{ number_format($ligne_ht, 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- ═══ PAIEMENT + TOTAUX ═══ -->
    <table class="bottom-row">
        <tr>
            <td style="width:45%; padding-right:20px; vertical-align:top;">
                <div class="paiement-title">PAIEMENT</div>
                @if($dernierPaiement)
                    <div class="paiement-detail">
                        Mode de paiement : <strong>{{ $dernierPaiement->mode_paiement_label }}</strong><br>
                        Montant reçu : <strong>{{ number_format($dernierPaiement->montant, 0, ',', ' ') }} FCFA</strong><br>
                        @if($dernierPaiement->montant > $facture->total_ttc)
                            Monnaie rendue : <strong>{{ number_format($dernierPaiement->montant - $facture->total_ttc, 0, ',', ' ') }} FCFA</strong>
                        @endif
                    </div>
                @else
                    <div class="paiement-detail">
                        Mode de paiement : —<br>
                        Montant reçu : —
                    </div>
                @endif
            </td>
            <td style="width:55%; text-align:right; vertical-align:top;">
                <div class="totals-box">
                    <div class="totals-line">
                        <div class="totals-label">Sous-total HT</div>
                        <div class="totals-value">{{ number_format($facture->total_ht, 0, ',', ' ') }} FCFA</div>
                    </div>
                    @php
                        $total_tva = $facture->total_ttc - $facture->total_ht;
                    @endphp
                    <div class="totals-line">
                        <div class="totals-label">TVA ({{ $total_tva > 0 ? number_format(($total_tva / $facture->total_ht) * 100, 0) : '0' }}%)</div>
                        <div class="totals-value">{{ number_format($total_tva, 0, ',', ' ') }} FCFA</div>
                    </div>
                    <div class="totals-line">
                        <div class="totals-label">Remise</div>
                        <div class="totals-value">0 FCFA</div>
                    </div>
                    <div class="totals-line total-ttc">
                        <div class="totals-label">TOTAL TTC</div>
                        <div class="totals-value">{{ number_format($facture->total_ttc, 0, ',', ' ') }} FCFA</div>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- ═══ MONTANT EN LETTRES ═══ -->
    <div class="lettres-bar">
        <strong>Arrêtée la présente facture à la somme de :</strong>&nbsp;&nbsp;
        {{ $facture->montant_en_lettres }} francs CFA.
    </div>

    <!-- ═══ QR CODE + INFOS FISCALES + SIGNATURE ═══ -->
    @if($facture->estCertifiee() && $facture->certification)
    <table class="fiscal-row">
        <tr>
            <!-- QR CODE DGI -->
            <td class="fiscal-col fiscal-qr" style="text-align:center; width:25%;">
                <div class="fiscal-title">QR Code</div>
                @if($facture->certification->qr_code_data)
                    @if(str_starts_with($facture->certification->qr_code_data, 'data:') || str_starts_with($facture->certification->qr_code_data, 'http'))
                        <img src="{{ $facture->certification->qr_code_data }}" alt="QR Code DGI">
                    @else
                        <img src="data:image/png;base64,{{ $facture->certification->qr_code_data }}" alt="QR Code DGI">
                    @endif
                @else
                    <div style="width:90px;height:90px;border:1px dashed #ccc;margin:0 auto;"></div>
                @endif
            </td>

            <!-- INFORMATIONS FISCALES -->
            <td class="fiscal-col-center" style="width:50%; padding:10px 14px;">
                <div class="fiscal-title">Informations Fiscales (e-MECeF)</div>
                <div class="fiscal-detail">
                    <strong>NIM :</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : {{ $facture->certification->nim ?? '—' }}<br>
                    <strong>Compteur :</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
                    @if($facture->certification->counters && is_array($facture->certification->counters))
                        {{ implode(', ', $facture->certification->counters) }}
                    @else
                        —
                    @endif
                    <br>
                    <strong>Hash :</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : <span style="font-size:7px;">{{ substr($facture->certification->signature ?? '', 0, 32) ?: '—' }}</span><br>
                    <strong>Date certification :</strong> : {{ $facture->certification->created_at ? $facture->certification->created_at->format('d / m / Y H:i:s') : '—' }}<br>
                    <strong>Statut :</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : <span class="statut-badge">CERTIFIÉE</span>
                </div>
            </td>

            <!-- SIGNATURE FISCALE -->
            <td class="fiscal-col fiscal-sig" style="text-align:center; width:25%;">
                <div class="fiscal-title">Signature Fiscale</div>
                @if($parametres->cachet && file_exists(storage_path('app/public/' . $parametres->cachet)))
                    @php
                        $cachetData = base64_encode(file_get_contents(storage_path('app/public/' . $parametres->cachet)));
                        $cachetMime = mime_content_type(storage_path('app/public/' . $parametres->cachet));
                    @endphp
                    <img src="data:{{ $cachetMime }};base64,{{ $cachetData }}" style="width:80px; height:80px; margin-bottom:4px; border:none;">
                @else
                    <div class="dgi-stamp">
                        <div style="font-size:7px; text-transform:uppercase; line-height:1.3;">
                            Direction Générale<br>des Impôts<br><br>
                            <strong style="font-size:10px;">DGI</strong><br>
                            <strong style="font-size:8px;">BÉNIN</strong><br>
                            <span style="font-size:6px;">République du Bénin</span>
                        </div>
                    </div>
                @endif
                @if($facture->certification->signature)
                    <div style="font-size:7px; color:#666; margin-top:4px; font-style:italic; font-family:DejaVu Sans;">Signé</div>
                @endif
            </td>
        </tr>
    </table>
    @endif

    <!-- ═══ CONDITIONS + MERCI ═══ -->
    <table style="width:100%; border-collapse:collapse; margin-bottom:14px;">
        <tr>
            <td style="width:60%; vertical-align:top; padding-right:20px;">
                <div class="conditions-box">
                    <div class="conditions-title">CONDITIONS</div>
                    <div class="conditions-text">
                        Merci pour votre confiance.<br>
                        Aucun remboursement ni échange après vente.
                    </div>
                </div>
            </td>
            <td style="width:40%; text-align:right; vertical-align:middle;">
                <div class="merci-text">Merci !</div>
                <div class="merci-sub">L'équipe {{ strtoupper($parametres->nom_societe) }}</div>
            </td>
        </tr>
    </table>

    <!-- ═══ FOOTER ═══ -->
</div>
<div class="footer-band">
    <table class="footer-inner">
        <tr>
            <td>
                <strong style="color:#fff;">{{ strtoupper($parametres->nom_societe) }}</strong> &copy; {{ now()->year }} — Tous droits réservés
            </td>
            <td class="right">
                @if($parametres->email){{ $parametres->email }} &nbsp;|&nbsp; @endif
                @if($parametres->telephone){{ $parametres->telephone }} &nbsp;|&nbsp; @endif
                @if($parametres->site_web){{ $parametres->site_web }} @endif
            </td>
        </tr>
    </table>
</div>

</body>
</html>
