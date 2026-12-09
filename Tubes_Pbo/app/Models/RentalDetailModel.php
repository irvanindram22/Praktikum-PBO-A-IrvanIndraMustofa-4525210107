<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalDetailModel extends Model
{
    protected $table = 'rental_details';
    protected $fillable = ['rental_id', 'play_station_id', 'duration_hours', 'hourly_rate', 'subtotal'];
    public function rental(): BelongsTo { return $this->belongsTo(RentalModel::class, 'rental_id'); }
    public function playStation(): BelongsTo { return $this->belongsTo(PlayStation::class); }
}
