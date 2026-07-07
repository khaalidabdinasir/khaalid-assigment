<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'description',
        'price',
        'quantity',
        'reorder_level',
        'category',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    protected static function booted(): void
    {
        static::creating(function (Item $item) {
            if (empty($item->sku)) {
                $item->sku = 'KDK-'.strtoupper(str()->random(6));
            }
        });
    }
}
