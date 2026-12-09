<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['rental_id', 'method', 'amount', 'status', 'reference'];
    protected function casts(): array { return ['amount' => 'integer']; }
    public function rental(): BelongsTo { return $this->belongsTo(RentalModel::class, 'rental_id'); }
}
