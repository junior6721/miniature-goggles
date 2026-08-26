<?php

namespace App\Providers;

use App\Models\Parametre;
use App\Models\Produit;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ==== Partage des produits en stock bas avec toutes les vues ====
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $produitsStockBas = Produit::where('quantite_stock', '<', 5)
                    ->orderBy('quantite_stock', 'asc')
                    ->get();
                $view->with('produitsStockBas', $produitsStockBas);
            }
        });
        // ==== FIN AJOUT ====

        // Protection : évite un crash pendant "artisan config:cache"
        // quand aucune base de données n'est encore accessible (ex: build Railway/Vercel)
        try {
            if (Schema::hasTable('parametres')) {
                View::share('parametres', Parametre::instance());
            } else {
                View::share('parametres', new Parametre([
                    'nom_societe' => 'Inventix',
                ]));
            }
        } catch (\Throwable $e) {
            View::share('parametres', new Parametre([
                'nom_societe' => 'Inventix',
            ]));
        }

        if (env('APP_ENV') == 'production') {
            URL::forceScheme('https');
        }
    }
}
