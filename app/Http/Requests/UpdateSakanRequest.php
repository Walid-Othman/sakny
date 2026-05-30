<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSakanRequest extends FormRequest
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
            'name'=>['sometimes','string','max:255'],
            'governorate'=>['sometimes','string','max:255'],
            'city'=>['sometimes','string','max:255'],
            'street'=>['sometimes','string','max:255'],
            'price'=>['sometimes','numeric'],
            'type'=>['sometimes','required','in:male,female,family'],
            'images'=>['array','max:4'],
            'images.*'=>['sometimes','image','mimes:jpeg,png,jpg,gif','max:2048'],
        ];
    }
}
