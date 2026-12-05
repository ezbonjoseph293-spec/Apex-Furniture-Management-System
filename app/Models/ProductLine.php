<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ProductLine extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(
            Material::class,
            'product_line_material',
            'product_line_id',
            'material_id'
        )
            ->withPivot('quantity_required')
            ->withTimestamps();
    }

    protected static function booted(): void
    {
        static::creating(function (ProductLine $productLine) {
            if (empty($productLine->slug)) {
                $productLine->slug = Str::slug($productLine->name);
            }
        });
    }
}
