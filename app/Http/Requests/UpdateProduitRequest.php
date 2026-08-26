<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $produitId = $this->route('produit')->id;

        return [
            'nom' => 'required|string|max:255',
            'reference' => 'required|string|unique:produits,reference,'.$produitId,
            'code_barre' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'tax_group' => 'required|string|in:A,B,C,D',
            'stock_minimum' => 'required|integer|min:0',
            'unite' => 'required|string|max:50',
            'categorie_id' => 'required|exists:categories,id',
            'actif' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du produit est obligatoire.',
            'reference.required' => 'La référence est obligatoire.',
            'reference.unique' => 'Cette référence existe déjà.',
            'prix_achat.required' => 'Le prix d\'achat est obligatoire.',
            'prix_vente.required' => 'Le prix de vente est obligatoire.',
            'tax_group.in' => 'Le groupe de taxe doit être A, B, C ou D.',
            'categorie_id.required' => 'La catégorie est obligatoire.',
            'categorie_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
        ];
    }
}
