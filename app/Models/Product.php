<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'is_schedulable',
        'start_date',
        'end_date',
        'allowed_days',
    ];
    protected $casts = [
        'allowed_days' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_schedulable' => 'boolean',
    ];

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }
}
