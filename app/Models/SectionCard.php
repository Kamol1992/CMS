<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id',
        'type',
        'subtitle',
        'title',
        'description',
        'image_path',
        'image_alt',
        'icon',
        'link_url',
        'link_label',
        'link_target',
        'styles',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'styles' => 'array',
        'is_active' => 'boolean',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
