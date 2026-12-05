<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderMaterialAllocation extends Model
{
    protected $fillable = [
        'order_id',
        'material_id',
        'quantity_allocated',
        'quantity_consumed',
        'status',
        'allocated_by',
        'released_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity_allocated' => 'decimal:2',
            'quantity_consumed' => 'decimal:2',
            'released_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function allocatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }
}
