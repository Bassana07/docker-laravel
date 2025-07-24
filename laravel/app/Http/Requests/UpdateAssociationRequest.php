<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssociationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:associations,email,'.$this->association->id,
            'photo' => 'nullable|mimes:jpg,jpeg,png,gif|image|max:5120',
            'description' => 'nullable|string',
        ];
    }
}
