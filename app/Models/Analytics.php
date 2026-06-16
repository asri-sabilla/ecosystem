<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
    protected $table = 'analytics';

    protected $fillable = [
        'facility_name',
        'efficiency_rate',
        'waste_output',
        'energy_usage',
        'ai_confidence',
        'status'
    ];
}