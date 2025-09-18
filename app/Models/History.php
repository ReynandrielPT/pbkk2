<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $fillable = [
        'user_id',
        'expression',
        'result'
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
