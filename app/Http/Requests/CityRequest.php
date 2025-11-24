<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'county_id' => 'required|integer',
            'zip_code' => 'required|string|max:10'
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'A város neve kötelező.',
            'name.string' => 'A város neve szöveg kell legyen.',
            'name.max' => 'A város neve maximum 255 karakter lehet.',
            'county_id.required' => 'A megye kiválasztása kötelező.',
            'county_id.integer' => 'A megye azonosítója szám kell legyen.',
            'zip_code.required' => 'Az irányítószám kötelező.',
            'zip_code.string' => 'Az irányítószám szöveg kell legyen.',
            'zip_code.max' => 'Az irányítószám maximum 10 karakter lehet.'
        ];
    }
}
