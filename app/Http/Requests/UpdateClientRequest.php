<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'societe' => 'nullable|string|max:255',
            'ifu' => 'nullable|string|max:50',
            'contact' => 'required_without:societe|nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string',
            'actif' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'contact.required_without' => 'Le contact est obligatoire si aucune société n\'est renseignée.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
        ];
    }
}
