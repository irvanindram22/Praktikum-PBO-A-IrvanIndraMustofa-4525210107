<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlayStationRequest;
use App\Http\Requests\UpdatePlayStationRequest;
use App\Services\PlayStationService;
use Illuminate\Http\Request;

class PlayStationController extends Controller
{
    public function __construct(private readonly PlayStationService $service) {}

    public function index(Request $request)
    {
        return response()->json(['success' => true, 'message' => 'Daftar unit PlayStation', 'data' => $this->service->list($request->only(['status', 'type_id', 'search', 'sort', 'direction', 'per_page']))]);
    }

    public function show(int $playstation)
    {
        return response()->json(['success' => true, 'message' => 'Detail unit PlayStation', 'data' => $this->service->detail($playstation)]);
    }

    public function store(StorePlayStationRequest $request)
    {
        return response()->json(['success' => true, 'message' => 'Unit berhasil ditambahkan', 'data' => $this->service->create($request->validated())], 201);
    }

    public function update(UpdatePlayStationRequest $request, int $playstation)
    {
        return response()->json(['success' => true, 'message' => 'Unit berhasil diperbarui', 'data' => $this->service->update($playstation, $request->validated())]);
    }

    public function destroy(int $playstation)
    {
        $this->service->delete($playstation);
        return response()->json(['success' => true, 'message' => 'Unit berhasil dihapus', 'data' => null]);
    }
}
