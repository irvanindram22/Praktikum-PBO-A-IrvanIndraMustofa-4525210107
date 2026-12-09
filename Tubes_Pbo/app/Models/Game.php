<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    protected $fillable = ['game_category_id', 'title', 'description', 'status'];
    public function category(): BelongsTo { return $this->belongsTo(GameCategory::class, 'game_category_id'); }
    public function compatibleTypes(): BelongsToMany { return $this->belongsToMany(PlayStationType::class, 'game_play_station_type'); }
}
