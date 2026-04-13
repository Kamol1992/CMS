<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MenuItem;

class link_type extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    // public function menuItems()
    // {
    //     return $this->hasMany(Menu::class, 'link_type','name');
    // }
}
