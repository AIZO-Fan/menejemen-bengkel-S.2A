<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceOrderItem extends Model
{
    protected $fillable = [
        'service_order_id',
        'item_name',
        'type',
        'qty',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'integer',
        'subtotal' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (ServiceOrderItem $item) {
            $item->subtotal = $item->qty * $item->unit_price;
        });

        static::saved(function (ServiceOrderItem $item) {
            $item->serviceOrder?->recalculateTotals();
        });

        static::deleted(function (ServiceOrderItem $item) {
            $item->serviceOrder?->recalculateTotals();
        });
    }

    public function serviceOrder(): BelongsTo
    {
        return $this->belongsTo(ServiceOrder::class);
    }
}
