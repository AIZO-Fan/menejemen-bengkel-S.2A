<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopSetting extends Model
{
    protected $fillable = [
        'name',
        'tagline',
        'description',
        'address',
        'phone',
        'whatsapp',
        'email',
        'operating_hours',
    ];

    public static function current(): self
    {
        return static::first() ?? new static([
            'name' => 'Bengkel S.2A',
            'tagline' => 'Presisi Mekanik, Performa Maksimal',
            'description' => 'Bengkel mobil modern dengan standar diagnosa komputerisasi, mekanik berpengalaman, dan transparansi biaya sebelum pengerjaan.',
            'address' => 'Jl. Raya Otomotif No. 88, Jakarta Selatan',
            'whatsapp' => '6281234567890',
            'email' => 'service@apexautogarage.id',
            'operating_hours' => 'Senin - Sabtu: 08.00 - 17.30 WIB',
        ]);
    }
}
