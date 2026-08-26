<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:fournisseur,client',
            'fournisseur_id' => 'required_if:type,fournisseur|nullable|exists:fournisseurs,id',
            'client_id' => 'required_if:type,client|nullable|exists:clients,id',
            'date_commande' => 'required|date',
            'notes' => 'nullable|string',
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'produits.*.prix' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type de commande est obligatoire.',
            'type.in' => 'Le type doit être fournisseur ou client.',
            'fournisseur_id.required_if' => 'Le fournisseur est obligatoire.',
            'client_id.required_if' => 'Le client est obligatoire.',
            'produits.required' => 'Au moins un produit est obligatoire.',
            'produits.min' => 'Au moins un produit est obligatoire.',
            'produits.*.id.required' => 'Le produit est obligatoire.',
            'produits.*.quantite.required' => 'La quantité est obligatoire.',
            'produits.*.quantite.min' => 'La quantité doit être au moins 1.',
            'produits.*.prix.required' => 'Le prix unitaire est obligatoire.',
        ];
    }
}
