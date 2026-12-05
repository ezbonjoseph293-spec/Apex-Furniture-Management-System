<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'user_id',
        'client_number',
        'company_name',
        'contact_person',
        'phone',
        'alternative_phone',
        'address',
        'city',
        'country',
        'client_type',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }


    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }


}
