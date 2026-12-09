<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $data = Game::with(['category', 'compatibleTypes'])
            ->when($request->query('search'), fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->when($request->query('category_id'), fn ($q, $v) => $q->where('game_category_id', $v))
            ->paginate(min((int) $request->query('per_page', 15), 100));
        return response()->json(['success' => true, 'message' => 'Daftar game', 'data' => $data]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);
        $data = $request->validate([
            'game_category_id' => ['required', 'exists:game_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
            'compatible_type_ids' => ['required', 'array', 'min:1'],
            'compatible_type_ids.*' => ['integer', 'exists:play_station_types,id'],
        ]);
        $ids = $data['compatible_type_ids'];
        unset($data['compatible_type_ids']);
        $game = Game::create($data);
        $game->compatibleTypes()->sync($ids);
        return response()->json(['success' => true, 'message' => 'Game berhasil dibuat', 'data' => $game->load(['category', 'compatibleTypes'])], 201);
    }
}
