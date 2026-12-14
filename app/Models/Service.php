<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'estimated_price',
        'estimated_duration',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'estimated_price' => 'integer',
        'is_active' => 'boolean',
    ];

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
