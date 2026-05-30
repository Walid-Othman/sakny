<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSakanRequest extends FormRequest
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
            'name'=>['required','string','max:255'],
            'governorate'=>['required','string','max:255'],
            'city'=>['required','string','max:255'],
            'street'=>['required','string','max:255'],
            'price'=>['required','integer'],
            'type'=>['required','in:male,female,family'],
            'images'=>['required','array','max:4'],
            'images.*'=>['image','mimes:jpeg,png,jpg,gif','max:2048'],
        ];

    }
public function messages(): array
{
    return 
    [
        'name.required'=>'حقل الاسم مطلوب',
        'governorate.required'=>'حقل المحافظة مطلوب',
        'city.required'=>'حقل المدينة مطلوب',
        'street.required'=>'حقل الشارع مطلوب',
        'price.required'=>'حقل السعر مطلوب',
        'type.required'=>'حقل النوع مطلوب',
        'images.required'=>'حقل الصور مطلوب',
        'images.array'=>'حقل الصور يجب ان يكون مصفوفة',
        'images.max'=>'لا يمكن رفع اكثر من 4 صور',
        'images.*.image'=>'كل ملف في الصور يجب ان يكون صورة',
        'images.*.mimes'=>'نوع الصورة غير مدعوم',
        'images.*.max'=>'حجم الصورة لا يجب ان يتجاوز 2 ميجابايت',
    ];
}
}