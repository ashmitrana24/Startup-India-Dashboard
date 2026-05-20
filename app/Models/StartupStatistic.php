<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StartupStatistic extends Model
{
    use HasFactory;

    protected $table = 'startup_statistics';

    protected $fillable = [
        'state_id',
        'sector_id',
        'year',
        'startup_count',
        'funding_amount',
        'jobs_created',
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }
}
