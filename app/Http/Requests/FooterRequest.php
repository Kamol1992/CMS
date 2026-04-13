<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FooterRequest extends FormRequest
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
        if($this->isMethod('PUT')) {
            return [
                'footer' => ['required', 'array'],
                'footer.*.id' => ['required', 'exists:footers,id'],
                'footer.*.title' => ['nullable', 'string'],
                'footer.*.text' => ['nullable', 'string'],
                'footer.*.image_alt' => ['nullable', 'string'],
                'footer.*.image_path' => ['nullable', 'image'],
            ];
        }
        else {
            return [
                'footer' => ['required', 'array'],
                'footer.*.title' => ['nullable', 'string'],
                'footer.*.text' => ['nullable', 'string'],
                'footer.*.image_alt' => ['nullable', 'string'],
                'footer.*.image_path' => ['nullable', 'image'],
            ];
        }
    }

}
