<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'body', 'slug', 'cover'];

    protected $appends = ['is_featured'];

    protected $hidden = [
        'slug',
        'is_featured'
    ];

    public function isFeatured(): Attribute
    {
        return new Attribute(get: fn() => 'TESTE');
    }

    // protected function casts(): array
    // {
    //     return [
    //         'created_at' => 'datetime:d/m/Y H:i:s',
    //         'updated_at' => 'datetime:d/m/Y H:i:s'
    //     ];
    // }

    // protected function serializeDate(DateTimeInterface $date): string
    // {
    //     return $date->format('d/m/Y H:i:s');
    // }
}
