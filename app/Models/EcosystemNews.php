<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcosystemNews extends Model
{
    use HasFactory;

    protected $table = 'ecosystem_news';

    protected $fillable = [
        'title',
        'description',
        'link',
        'published_at',
        'source',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
