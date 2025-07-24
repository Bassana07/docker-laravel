<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnfantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'sexe' => 'required|string|in:Masculin,Féminin',
            'pays' => 'required|string|max:255',
            'situation' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'actif' => 'sometimes|boolean',
            'association_id' => 'required|exists:associations,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire',
            'prenom.required' => 'Le prénom est obligatoire',
            'date_naissance.required' => 'La date de naissance est obligatoire',
            'date_naissance.date' => 'La date de naissance doit être une date valide',
            'sexe.required' => 'Le sexe est obligatoire',
            'sexe.in' => 'Le sexe doit être Masculin ou Féminin',
            'pays.required' => 'Le pays est obligatoire',
            'photo.image' => 'Le fichier doit être une image',
            'photo.mimes' => 'L\'image doit être de type: jpeg, png, jpg ou gif',
            'photo.max' => 'L\'image ne doit pas dépasser 2Mo',
            'association_id.required' => 'L\'association est obligatoire',
            'association_id.exists' => 'L\'association sélectionnée n\'existe pas',
        ];
    }
}
