<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $fillable = [
        'material_code',
        'name',
        'category',
        'unit_of_measurement',
        'quantity_in_stock',
        'minimum_stock_level',
        'unit_cost',
        'description',
        'supplier_name',
        'supplier_contact',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quantity_in_stock' => 'decimal:2',
            'minimum_stock_level' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function isLowStock(): bool
    {
        return $this->quantity_in_stock <= $this->minimum_stock_level;
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(MaterialTransaction::class);
    }

    public function orderAllocations(): HasMany
    {
        return $this->hasMany(OrderMaterialAllocation::class);
    }


    public function productLines(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductLine::class,
            'product_line_material',
            'material_id',
            'product_line_id'
        )
            ->withPivot('quantity_required')
            ->withTimestamps();
    }
}
