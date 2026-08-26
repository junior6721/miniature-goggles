<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaiementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $facture = $this->route('facture');
        if (is_numeric($facture)) {
            $facture = \App\Models\Facture::find($facture);
        }
        $resteAPayer = $facture ? $facture->reste_a_payer : 0;

        return [
            'montant' => 'required|numeric|min:0.01|max:'.$resteAPayer,
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|in:especes,virement,cheque,mobile_money,autre',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'montant.required' => 'Le montant est obligatoire.',
            'montant.min' => 'Le montant doit être au moins 0.01.',
            'montant.max' => 'Le montant ne peut pas dépasser le reste à payer.',
            'date_paiement.required' => 'La date du paiement est obligatoire.',
            'mode_paiement.required' => 'Le mode de paiement est obligatoire.',
            'mode_paiement.in' => 'Le mode de paiement sélectionné est invalide.',
        ];
    }
}
