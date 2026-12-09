<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayStation extends Model
{
    protected $fillable = ['play_station_type_id', 'code', 'condition', 'hourly_rate', 'status'];
    protected function casts(): array { return ['hourly_rate' => 'integer']; }
    public function type(): BelongsTo { return $this->belongsTo(PlayStationType::class, 'play_station_type_id'); }
}
