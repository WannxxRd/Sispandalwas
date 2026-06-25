<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LandbaseProfile extends Model
{
    protected $fillable = ['user_id', 'homestay_name', 'operator_name', 'max_guests'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
