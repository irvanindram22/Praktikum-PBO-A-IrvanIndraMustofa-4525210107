<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRecord extends Model
{
    protected $table = 'returns';
    protected $fillable = ['rental_id', 'returned_at', 'condition', 'late_hours', 'fine_amount', 'notes'];
    protected function casts(): array { return ['returned_at' => 'datetime', 'late_hours' => 'integer', 'fine_amount' => 'integer']; }
    public function rental(): BelongsTo { return $this->belongsTo(RentalModel::class, 'rental_id'); }
}
