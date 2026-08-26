<?php

namespace App\Jobs;

use App\Models\Facture;
use App\Services\EmecefService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CertifyFactureJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $backoff = 30;

    public function __construct(
        public Facture $facture
    ) {}

    public function handle(EmecefService $service): void
    {
        try {
            $response = $service->soumettre($this->facture);
            $service->enregistrerCertification($this->facture, $response);

            Log::info('Facture certifiee avec succes', [
                'facture' => $this->facture->numero,
            ]);
        } catch (\Exception $e) {
            Log::error('Echec certification facture', [
                'facture' => $this->facture->numero,
                'tentative' => $this->attempts(),
                'erreur' => $e->getMessage(),
            ]);

            $service->marquerEchec($this->facture, $e->getMessage());

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::critical('Job certification definitivement echoue', [
            'facture' => $this->facture->numero,
            'erreur' => $exception->getMessage(),
        ]);
    }
}
