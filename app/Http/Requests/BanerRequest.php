<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BanerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'image|mimes:jpg,jpeg,png,webp|max:5120', // max 5MB
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
