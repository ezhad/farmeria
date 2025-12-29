<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Livestock extends Model
{
    protected $fillable = [
        'species',
        'breed',
        'purpose',
        'date_of_birth',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
