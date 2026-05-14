<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthCenter extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'country_code',
        'latitude',
        'longitude',
        'phone',
        'is_emergency_hotline',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_emergency_hotline' => 'boolean',
        ];
    }
}
