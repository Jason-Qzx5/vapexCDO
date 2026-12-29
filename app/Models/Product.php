<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'name',
        'slug',
        'category',
        'manufacturer',
        'specifications',
        'description',
        'compliance_status',
        'image_path',
        'is_published',
        'stock',
        'menthol_rating',
        'flavor_rating',
        'sweetness_rating',
        'sensation_rating',
        'recommendation',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'stock' => 'integer',
            'menthol_rating' => 'integer',
            'flavor_rating' => 'integer',
            'sweetness_rating' => 'integer',
            'sensation_rating' => 'integer',
        ];
    }

    public function getDisplayNameAttribute(): string
    {
        return trim($this->brand.' '.$this->name);
    }
}
