<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PlayStationType;
use App\Models\PlayStation;
use App\Models\GameCategory;
use App\Models\Game;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@rpsreis.test'], [
            'name' => 'Admin RPS REIS', 'password' => Hash::make('password'),
            'role' => 'admin', 'is_active' => true,
        ]);
        User::updateOrCreate(['email' => 'customer@rpsreis.test'], [
            'name' => 'Pelanggan Demo', 'password' => Hash::make('password'),
            'role' => 'customer', 'is_active' => true,
        ]);

        foreach (['PlayStation 3', 'PlayStation 4', 'PlayStation 5'] as $name) {
            PlayStationType::firstOrCreate(['name' => $name]);
        }
        foreach (PlayStationType::all() as $i => $type) {
            PlayStation::firstOrCreate(['code' => 'RPS-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)], [
                'play_station_type_id' => $type->id, 'condition' => 'good',
                'hourly_rate' => 15000 + ($i * 10000), 'status' => 'available',
            ]);
        }
        $category = GameCategory::firstOrCreate(['name' => 'Adventure']);
        $game = Game::firstOrCreate(['title' => 'Demo Adventure'], [
            'game_category_id' => $category->id, 'description' => 'Data simulasi buatan kelompok.',
            'status' => 'active',
        ]);
        $game->compatibleTypes()->sync(PlayStationType::pluck('id'));
    }
}
