<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcosystemMetric extends Model
{
    use HasFactory;

    protected $table = 'ecosystem_metrics';

    protected $fillable = [
        'key',
        'value',
        'label',
        'source',
    ];

    protected $casts = [
        'value' => 'double',
    ];
}
