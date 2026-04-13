<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'withdrawn_on',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class, 'status', 'key');
    }
    public function pages()
    {
        return $this->hasMany(Page::class, 'status', 'key');
    }
    public function homes()
    {
        return $this->hasMany(Home::class, 'status', 'key');
    }
}
