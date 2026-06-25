<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiveSpot extends Model
{
    protected $fillable = [
        'cluster_id', 'name', 'description', 'image', 'is_open', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function cluster(): BelongsTo
    {
        return $this->belongsTo(Cluster::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(DiveSpotSession::class);
    }
}
