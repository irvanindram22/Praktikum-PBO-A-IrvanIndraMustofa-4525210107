<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RentalModel;
use App\Models\PlayStation;
use App\Models\RentalDetailModel;
use App\Enums\RentalStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $query = RentalModel::with(['details.playStation', 'customer']);
        if ($request->user()->role !== 'admin') $query->where('customer_id', $request->user()->id);
        return response()->json(['success' => true, 'message' => 'Daftar penyewaan', 'data' => $query->latest()->paginate(15)]);
    }

    public function show(Request $request, int $rental)
    {
        $item = RentalModel::with(['details.playStation', 'customer', 'payments'])->findOrFail($rental);
        abort_if($request->user()->role !== 'admin' && $item->customer_id !== $request->user()->id, 403);
        return response()->json(['success' => true, 'message' => 'Detail penyewaan', 'data' => $item]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'customer', 403);
        $data = $request->validate([
            'play_station_id' => ['required', 'exists:play_stations,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $rental = DB::transaction(function () use ($request, $data) {
            $unit = PlayStation::query()->lockForUpdate()->findOrFail($data['play_station_id']);
            if ($unit->status !== 'available') {
                throw ValidationException::withMessages(['play_station_id' => ['Unit tidak tersedia.']]);
            }
            $start = Carbon::parse($data['starts_at']);
            $end = $start->copy()->addHours($data['duration_hours']);
            $conflict = RentalModel::whereHas('details', fn ($q) => $q->where('play_station_id', $unit->id))
                ->whereIn('status', [RentalStatus::PENDING, RentalStatus::CONFIRMED, RentalStatus::ONGOING])
                ->where('starts_at', '<', $end)->where('ends_at', '>', $start)->exists();
            if ($conflict) throw ValidationException::withMessages(['play_station_id' => ['Jadwal unit bertabrakan.']]);

            $total = $unit->hourly_rate * $data['duration_hours'];
            $rental = RentalModel::create([
                'customer_id' => $request->user()->id, 'starts_at' => $start, 'ends_at' => $end,
                'total_amount' => $total, 'status' => RentalStatus::PENDING, 'notes' => $data['notes'] ?? null,
            ]);
            $rental->details()->create([
                'play_station_id' => $unit->id, 'duration_hours' => $data['duration_hours'],
                'hourly_rate' => $unit->hourly_rate, 'subtotal' => $total,
            ]);
            return $rental->load('details.playStation');
        });
        return response()->json(['success' => true, 'message' => 'Permintaan penyewaan dibuat; menunggu pembayaran/verifikasi', 'data' => $rental], 201);
    }

    public function cancel(Request $request, int $rental)
    {
        $item = RentalModel::findOrFail($rental);
        abort_if($request->user()->role !== 'admin' && $item->customer_id !== $request->user()->id, 403);
        if (!$item->status->canBeCancelled()) {
            throw ValidationException::withMessages(['status' => ['Penyewaan tidak dapat dibatalkan.']]);
        }
        $item->update(['status' => RentalStatus::CANCELLED]);
        return response()->json(['success' => true, 'message' => 'Penyewaan dibatalkan', 'data' => $item->refresh()]);
    }
}
