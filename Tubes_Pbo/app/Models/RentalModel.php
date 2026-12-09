<?php

namespace App\Models;

use App\Enums\RentalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalModel extends Model
{
    protected $table = 'rentals';
    protected $fillable = ['customer_id', 'starts_at', 'ends_at', 'total_amount', 'status', 'notes'];
    protected function casts(): array { return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'status' => RentalStatus::class, 'total_amount' => 'integer']; }
    public function details(): HasMany { return $this->hasMany(RentalDetailModel::class, 'rental_id'); }
    public function customer(): BelongsTo { return $this->belongsTo(User::class, 'customer_id'); }
    public function payments(): HasMany { return $this->hasMany(Payment::class, 'rental_id'); }
}
