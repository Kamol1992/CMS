<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'title',
        'subtitle',
        'content',
        'settings',
        'styles',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'settings' => 'array',
        'styles' => 'array',
        'is_active' => 'boolean'
    ];

    public function sectionable()
    {
        return $this->morphTo();
    }

    public function cards()
    {
        return $this->hasMany(SectionCard::class)->orderBy('sort_order');
    }
}
