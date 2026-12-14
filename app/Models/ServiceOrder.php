<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ServiceOrder extends Model
{
    public const STATUSES = [
        'menunggu' => 'Menunggu Antrean',
        'diperiksa' => 'Sedang Diperiksa',
        'dikerjakan' => 'Dalam Pengerjaan',
        'selesai' => 'Selesai Dikerjakan',
        'diambil' => 'Sudah Diambil',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const SOURCES = [
        'online' => 'Booking Online',
        'whatsapp' => 'WhatsApp',
        'telepon' => 'Telepon',
        'walk_in' => 'Datang Langsung',
    ];

    public const PAYMENT_STATUSES = [
        'belum_bayar' => 'Belum Bayar',
        'dp' => 'DP / Sebagian',
        'lunas' => 'Lunas',
    ];

    protected $fillable = [
        'booking_code',
        'customer_id',
        'vehicle_id',
        'service_id',
        'source',
        'scheduled_date',
        'scheduled_time',
        'complaint',
        'inspection_notes',
        'status',
        'estimated_cost',
        'total_cost',
        'paid_amount',
        'payment_status',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'estimated_cost' => 'integer',
        'total_cost' => 'integer',
        'paid_amount' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public static function generateBookingCode(): string
    {
        do {
            $code = 'BKL-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ServiceOrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function recalculateTotals(): void
    {
        $itemsTotal = (int) $this->items()->sum('subtotal');
        $paidTotal = (int) $this->payments()->sum('amount');

        $this->total_cost = $itemsTotal;
        $this->paid_amount = $paidTotal;

        if ($paidTotal <= 0) {
            $this->payment_status = 'belum_bayar';
        } elseif ($itemsTotal > 0 && $paidTotal >= $itemsTotal) {
            $this->payment_status = 'lunas';
        } else {
            $this->payment_status = 'dp';
        }

        $this->save();
    }

    public function getRemainingBalanceAttribute(): int
    {
        return max(0, $this->total_cost - $this->paid_amount);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getSourceLabelAttribute(): string
    {
        return self::SOURCES[$this->source] ?? $this->source;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }
}
