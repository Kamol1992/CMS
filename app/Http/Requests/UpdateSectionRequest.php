<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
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
            'name' => 'required|string|max:150',
            'type' => 'required|in:text,cards,image,cta',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',

            'settings' => 'nullable|array',
            'styles' => 'nullable|array',
            'background_image' => 'nullable|image|max:5120',
            'remove_background_image' => 'nullable|boolean',

            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',

            // 2. Walidacja kart.
            'cards' => 'nullable|array',
            'cards.*.id' => 'nullable|integer',
            'cards.*.title' => 'nullable|string|max:255',
            'cards.*.subtitle' => 'nullable|string|max:255',
            'cards.*.description' => 'nullable|string',

            'cards.*.image' => 'nullable|image|max:5120',
            'cards.*.image_alt' => 'nullable|string|max:255',
            'cards.*.icon' => 'nullable|string|max:100',

            'cards.*.link_url' => 'nullable|string|max:2048',
            'cards.*.link_label' => 'nullable|string|max:100',
            'cards.*.link_target' => 'nullable|in:_self,_blank',

            'cards.*.styles' => 'nullable|array',
            'cards.*.styles.background_color' => 'nullable|string|max:50',
            'cards.*.styles.text_color' => 'nullable|string|max:50',
            'cards.*.styles.text_align' => 'nullable|in:left,center,right',
            'cards.*.styles.border_radius' => 'nullable|string|max:50',
            'cards.*.styles.padding' => 'nullable|string|max:50',
            'cards.*.styles.border' => 'nullable|string|max:50',
            'cards.*.styles.border_color' => 'nullable|string|max:50',
            'cards.*.styles.font_scale' => 'nullable|string|max:50',
        ];
    }
}
