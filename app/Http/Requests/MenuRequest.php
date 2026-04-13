<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize()
    {
        return true; // jeśli masz auth, możesz to zmienić
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'integer'],
            'link_type_id' => ['required', 'in:page,post,custom'],
            'page_id' => ['nullable', 'required_if:link_type_id,page', 'integer'],
            'post_id' => ['nullable', 'required_if:link_type_id,post', 'integer'],
            'url' => ['nullable', 'required', 'integer'],
            'order' => ['required', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Nazwa elementu menu jest wymagana.',
            'type.in' => 'Nieprawidłowy typ linku.',
            'page_url.required_if' => 'Musisz wybrać stronę.',
            'post_url.required_if' => 'Musisz wybrać post.',
            'url' => 'Musisz wybrać stronę.',
            'order.required' => 'Musisz podać kolejność.',
        ];
    }
}
