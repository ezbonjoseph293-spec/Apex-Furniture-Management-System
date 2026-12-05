<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'client_id',
        'sales_manager_id',
        'designer_id',
        'order_date',
        'required_delivery_date',
        'status',
        'total_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'required_delivery_date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)
            ->latest();
    }

    public function orderRevisions(): HasMany
    {
        return $this->hasMany(OrderRevision::class)
            ->latest();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function salesManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_manager_id');
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'designer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function materialAllocations(): HasMany
    {
        return $this->hasMany(OrderMaterialAllocation::class);
    }

    public function productionSchedules(): HasMany
    {
        return $this->hasMany(ProductionSchedule::class);
    }

    public function designFiles(): HasMany
    {
        return $this->hasMany(DesignFile::class)
            ->orderByDesc('revision_number');
    }


    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
    

}
