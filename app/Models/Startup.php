<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Startup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sector_id',
        'state_id',
        'funding_amount',
        'founded_year',
        'status',
    ];

    protected $casts = [
        'funding_amount' => 'decimal:2',
        'founded_year' => 'integer',
    ];

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function fundings(): HasMany
    {
        return $this->hasMany(Funding::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
}
