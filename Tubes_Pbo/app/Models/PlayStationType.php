<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlayStationType extends Model
{
    protected $fillable = ['name', 'description'];
    public function units(): HasMany { return $this->hasMany(PlayStation::class); }
}
