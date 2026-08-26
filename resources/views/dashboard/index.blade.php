@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')

<!-- ── STATS BUSINESS ── -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num" style="font-size:20px;">{{ number_format($stats['ca_mois'], 0, ',', ' ') }} F</div>
          <div class="stat-label">CA du mois</div>
        </div>
        <div class="stat-icon" style="background:rgba(26,115,232,0.15);">
          <i class="bi bi-graph-up-arrow" style="color:#1a73e8;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num" style="font-size:20px;">{{ number_format($stats['ca_jour'], 0, ',', ' ') }} F</div>
          <div class="stat-label">CA du jour</div>
        </div>
        <div class="stat-icon" style="background:rgba(40,167,69,0.15);">
          <i class="bi bi-cash-coin" style="color:#28a745;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num" style="font-size:20px;">{{ number_format($stats['achats_mois'], 0, ',', ' ') }} F</div>
          <div class="stat-label">Achats du mois</div>
        </div>
        <div class="stat-icon" style="background:rgba(220,53,69,0.15);">
          <i class="bi bi-cart-plus" style="color:#dc3545;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num" style="font-size:20px; {{ $stats['marge_mois'] >= 0 ? 'color:#28a745;' : 'color:#dc3545;' }}">
            {{ number_format($stats['marge_mois'], 0, ',', ' ') }} F
          </div>
          <div class="stat-label">Marge brute</div>
        </div>
        <div class="stat-icon" style="background:rgba(108,92,231,0.15);">
          <i class="bi bi-piggy-bank" style="color:#6c5ce7;"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ── STATS SECONDAIRES ── -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-2">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num">{{ $stats['total_produits'] }}</div>
          <div class="stat-label">Produits</div>
        </div>
        <div class="stat-icon" style="background:rgba(26,115,232,0.15);">
          <i class="bi bi-box" style="color:#1a73e8;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num">{{ $stats['total_clients'] }}</div>
          <div class="stat-label">Clients</div>
        </div>
        <div class="stat-icon" style="background:rgba(40,167,69,0.15);">
          <i class="bi bi-people" style="color:#28a745;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num">{{ $stats['total_fournisseurs'] }}</div>
          <div class="stat-label">Fournisseurs</div>
        </div>
        <div class="stat-icon" style="background:rgba(108,92,231,0.15);">
          <i class="bi bi-truck" style="color:#6c5ce7;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num text-warning">{{ $stats['ruptures'] }}</div>
          <div class="stat-label">Ruptures</div>
        </div>
        <div class="stat-icon" style="background:rgba(255,193,7,0.15);">
          <i class="bi bi-exclamation-triangle" style="color:#ffc107;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num" style="font-size:18px;">{{ number_format($stats['factures_impayees'], 0, ',', ' ') }} F</div>
          <div class="stat-label">{{ $stats['factures_impayees_count'] }} impayées</div>
        </div>
        <div class="stat-icon" style="background:rgba(220,53,69,0.15);">
          <i class="bi bi-file-earmark-excel" style="color:#dc3545;"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="stat-num">{{ $stats['commandes_attente'] }}</div>
          <div class="stat-label">En attente</div>
        </div>
        <div class="stat-icon" style="background:rgba(255,152,0,0.15);">
          <i class="bi bi-hourglass-split" style="color:#ff9800;"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ── GRAPHIQUES 30 JOURS ── -->
<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-graph-up me-2" style="color:#1a73e8;"></i>CA vs Achats — 30 derniers jours
        </span>
        <div class="d-flex gap-3" style="font-size:12px;">
          <span style="color:#28a745;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> CA</span>
          <span style="color:#dc3545;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Achats</span>
        </div>
      </div>
      <div class="card-body p-3">
        <canvas id="chartCA" height="200"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-currency-exchange me-2" style="color:#28a745;"></i>Valeur du stock
        </span>
      </div>
      <div class="card-body p-3 d-flex align-items-center justify-content-center">
        <canvas id="chartStock" height="200"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- ── GRAPHIQUES MOUVEMENTS + TOP PRODUITS ── -->
<div class="row g-3 mb-4">
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-bar-chart me-2" style="color:#1a73e8;"></i>Entrées vs Sorties — 7 derniers jours
        </span>
        <div class="d-flex gap-2" style="font-size:12px;">
          <span style="color:#28a745;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Entrées</span>
          <span style="color:#dc3545;"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Sorties</span>
        </div>
      </div>
      <div class="card-body p-3">
        <canvas id="chartMouvements" height="180"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-trophy me-2" style="color:#ffc107;"></i>Top 5 produits mouvementés
        </span>
      </div>
      <div class="card-body p-3 d-flex align-items-center justify-content-center">
        @if(count($graphique_top['data']) > 0)
          <canvas id="chartTop" height="180"></canvas>
        @else
          <div class="text-center" style="color:#9e9e9e;">
            <i class="bi bi-bar-chart" style="font-size:36px;display:block;margin-bottom:10px;"></i>
            Aucune donnée disponible
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- ── TOP CLIENTS + FOURNISSEURS ── -->
<div class="row g-3 mb-4">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-people me-2" style="color:#28a745;"></i>Top clients (CA)
        </span>
      </div>
      <div class="card-body p-3">
        @if(count($top_clients['labels']) > 0)
          <canvas id="chartClients" height="140"></canvas>
        @else
          <div class="text-center py-3" style="color:#9e9e9e;">Aucune donnée</div>
        @endif
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-truck me-2" style="color:#6c5ce7;"></i>Top fournisseurs (Achats)
        </span>
      </div>
      <div class="card-body p-3">
        @if(count($top_fournisseurs['labels']) > 0)
          <canvas id="chartFournisseurs" height="140"></canvas>
        @else
          <div class="text-center py-3" style="color:#9e9e9e;">Aucune donnée</div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- ── ALERTES + FACTURES IMPAYÉES ── -->
<div class="row g-3">
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-file-earmark-excel text-danger me-2"></i>Factures impayées
        </span>
        @if($stats['factures_impayees_count'] > 0)
          <span class="badge bg-danger">{{ $stats['factures_impayees_count'] }}</span>
        @endif
      </div>
      <div class="card-body px-4 py-2">
        @forelse($factures_impayees as $facture)
        <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid rgba(255,255,255,0.06);">
          <div>
            <div style="font-size:14px;font-weight:500;">{{ $facture->numero }}</div>
            <div style="font-size:12px;color:#9e9e9e;">
              {{ $facture->commande->client->societe ?? $facture->commande->fournisseur->societe ?? '-' }}
            </div>
          </div>
          <div class="text-end">
            <span style="font-size:13px;font-weight:600;color:#dc3545;">{{ number_format($facture->montant_total, 0, ',', ' ') }} F</span>
            <div style="font-size:11px;color:#9e9e9e;">{{ $facture->date_facture->format('d/m/Y') }}</div>
          </div>
        </div>
        @empty
        <div class="text-center py-4" style="color:#9e9e9e;">
          <i class="bi bi-check-circle text-success" style="font-size:28px;display:block;margin-bottom:8px;"></i>
          Aucune facture impayée !
        </div>
        @endforelse
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header py-3 px-4">
        <span style="font-size:15px;font-weight:600;">
          <i class="bi bi-exclamation-triangle text-warning me-2"></i>Alertes de stock
        </span>
      </div>
      <div class="card-body px-4 py-2">
        @forelse($alertes as $p)
        <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid rgba(255,255,255,0.06);">
          <div>
            <div style="font-size:14px;font-weight:500;">{{ $p->nom }}</div>
            <div style="font-size:12px;color:#9e9e9e;">{{ $p->categorie->nom ?? '' }} — Réf: {{ $p->reference }}</div>
          </div>
          <div class="text-end">
            <span class="badge-alerte">{{ $p->quantite_stock }} / {{ $p->stock_minimum }} {{ $p->unite }}</span>
            <div style="font-size:11px;color:#9e9e9e;">
              @if($p->quantite_stock == 0)
                <span style="color:#dc3545;font-weight:600;">RUPTURE</span>
              @else
                Reste {{ $p->quantite_stock - $p->stock_minimum + $p->stock_minimum }}
              @endif
            </div>
          </div>
        </div>
        @empty
        <div class="text-center py-4" style="color:#9e9e9e;">
          <i class="bi bi-check-circle text-success" style="font-size:28px;display:block;margin-bottom:8px;"></i>
          Aucune alerte !
        </div>
        @endforelse
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  // Données depuis PHP
  const labels       = @json($graphique_mouvements['labels']);
  const entrees      = @json($graphique_mouvements['entrees']);
  const sorties      = @json($graphique_mouvements['sorties']);
  const topLabels    = @json($graphique_top['labels']);
  const topData      = @json($graphique_top['data']);
  const caLabels     = @json($graphique_ca['labels']);
  const caData       = @json($graphique_ca['ca']);
  const achatsData   = @json($graphique_ca['achats']);
  const stockLabels  = @json($graphique_stock['labels']);
  const stockData    = @json($graphique_stock['data']);
  const clientsLabels = @json($top_clients['labels']);
  const clientsData   = @json($top_clients['data']);
  const fournisseursLabels = @json($top_fournisseurs['labels']);
  const fournisseursData   = @json($top_fournisseurs['data']);

  // Defaults Chart.js
  Chart.defaults.color = '#9e9e9e';
  Chart.defaults.font.family = "'Segoe UI', sans-serif";
  Chart.defaults.font.size = 12;

  // ── GRAPHIQUE CA vs ACHATS ──
  new Chart(document.getElementById('chartCA'), {
    type: 'line',
    data: {
      labels: caLabels,
      datasets: [
        {
          label: 'CA',
          data: caData,
          borderColor: '#28a745',
          backgroundColor: 'rgba(40,167,69,0.1)',
          fill: true,
          tension: 0.4,
          pointRadius: 2,
          pointHoverRadius: 6,
        },
        {
          label: 'Achats',
          data: achatsData,
          borderColor: '#dc3545',
          backgroundColor: 'rgba(220,53,69,0.1)',
          fill: true,
          tension: 0.4,
          pointRadius: 2,
          pointHoverRadius: 6,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1a1a1a',
          borderColor: 'rgba(255,255,255,0.1)',
          borderWidth: 1,
          padding: 10,
          callbacks: {
            label: ctx => ` ${ctx.dataset.label} : ${ctx.parsed.y.toLocaleString('fr-FR')} F`
          }
        }
      },
      scales: {
        x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e', maxTicksLimit: 10 } },
        y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e' }, beginAtZero: true }
      }
    }
  });

  // ── GRAPHIQUE STOCK 30 JOURS ──
  new Chart(document.getElementById('chartStock'), {
    type: 'line',
    data: {
      labels: stockLabels,
      datasets: [{
        label: 'Valeur stock',
        data: stockData,
        borderColor: '#1a73e8',
        backgroundColor: 'rgba(26,115,232,0.1)',
        fill: true,
        tension: 0.4,
        pointRadius: 0,
        pointHoverRadius: 6,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1a1a1a',
          borderColor: 'rgba(255,255,255,0.1)',
          borderWidth: 1,
          padding: 10,
          callbacks: {
            label: ctx => ` Valeur : ${ctx.parsed.y.toLocaleString('fr-FR')} F`
          }
        }
      },
      scales: {
        x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e', maxTicksLimit: 8 } },
        y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e' }, beginAtZero: true }
      }
    }
  });

  // ── GRAPHIQUE ENTRÉES vs SORTIES ──
  new Chart(document.getElementById('chartMouvements'), {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Entrées',
          data: entrees,
          backgroundColor: 'rgba(40,167,69,0.7)',
          borderColor: '#28a745',
          borderWidth: 1,
          borderRadius: 6,
        },
        {
          label: 'Sorties',
          data: sorties,
          backgroundColor: 'rgba(220,53,69,0.7)',
          borderColor: '#dc3545',
          borderWidth: 1,
          borderRadius: 6,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1a1a1a',
          borderColor: 'rgba(255,255,255,0.1)',
          borderWidth: 1,
          padding: 10,
          callbacks: {
            label: ctx => ` ${ctx.dataset.label} : ${ctx.parsed.y} unité(s)`
          }
        }
      },
      scales: {
        x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e' } },
        y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e', stepSize: 1 }, beginAtZero: true }
      }
    }
  });

  // ── GRAPHIQUE TOP PRODUITS (donut) ──
  @if(count($graphique_top['data']) > 0)
  const colors = [
    'rgba(26,115,232,0.8)',
    'rgba(40,167,69,0.8)',
    'rgba(255,193,7,0.8)',
    'rgba(220,53,69,0.8)',
    'rgba(108,92,231,0.8)',
  ];

  new Chart(document.getElementById('chartTop'), {
    type: 'doughnut',
    data: {
      labels: topLabels,
      datasets: [{
        data: topData,
        backgroundColor: colors,
        borderColor: '#0f0f0f',
        borderWidth: 3,
        hoverOffset: 8,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '65%',
      plugins: {
        legend: {
          position: 'bottom',
          labels: { color: '#9e9e9e', padding: 12, font: { size: 11 }, boxWidth: 12, usePointStyle: true }
        },
        tooltip: {
          backgroundColor: '#1a1a1a',
          borderColor: 'rgba(255,255,255,0.1)',
          borderWidth: 1,
          padding: 10,
          callbacks: { label: ctx => ` ${ctx.label} : ${ctx.parsed} mouvement(s)` }
        }
      }
    }
  });
  @endif

  // ── GRAPHIQUE TOP CLIENTS ──
  @if(count($top_clients['labels']) > 0)
  new Chart(document.getElementById('chartClients'), {
    type: 'bar',
    data: {
      labels: clientsLabels,
      datasets: [{
        label: 'CA',
        data: clientsData,
        backgroundColor: 'rgba(40,167,69,0.7)',
        borderColor: '#28a745',
        borderWidth: 1,
        borderRadius: 6,
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1a1a1a',
          callbacks: { label: ctx => ` CA : ${ctx.parsed.x.toLocaleString('fr-FR')} F` }
        }
      },
      scales: {
        x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e' } },
        y: { grid: { display: false }, ticks: { color: '#9e9e9e' } }
      }
    }
  });
  @endif

  // ── GRAPHIQUE TOP FOURNISSEURS ──
  @if(count($top_fournisseurs['labels']) > 0)
  new Chart(document.getElementById('chartFournisseurs'), {
    type: 'bar',
    data: {
      labels: fournisseursLabels,
      datasets: [{
        label: 'Achats',
        data: fournisseursData,
        backgroundColor: 'rgba(108,92,231,0.7)',
        borderColor: '#6c5ce7',
        borderWidth: 1,
        borderRadius: 6,
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1a1a1a',
          callbacks: { label: ctx => ` Achats : ${ctx.parsed.x.toLocaleString('fr-FR')} F` }
        }
      },
      scales: {
        x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9e9e9e' } },
        y: { grid: { display: false }, ticks: { color: '#9e9e9e' } }
      }
    }
  });
  @endif
</script>
@endsection