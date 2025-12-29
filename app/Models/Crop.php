<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'name',
        'scientific_name',
        'category',
        'variety',
        'growth_duration',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
