<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'categorie_id' => 'required|integer|exists:categories,id',
            'counts' => 'required|integer|min:1',
            'price' => 'required|numeric|min:1',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ];
    }
}
