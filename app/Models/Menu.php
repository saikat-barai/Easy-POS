<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'image',
        'title',
        'subtitle',
        'price',
        'short_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price'       => 'decimal:2',
            'short_order' => 'integer',
            'status'      => 'boolean',
        ];
    }
}
