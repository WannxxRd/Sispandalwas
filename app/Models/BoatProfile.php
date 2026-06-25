<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatProfile extends Model
{
    protected $fillable = ['user_id', 'boat_name', 'operator_name', 'current_passengers'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
