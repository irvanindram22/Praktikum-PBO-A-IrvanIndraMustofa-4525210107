<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RentalModel;
use App\Models\ReturnRecord;
use App\Models\PlayStation;
use App\Enums\RentalStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ReturnController extends Controller
{
    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $request->validate([
            'rental_id' => ['required', 'exists:rentals,id'],
            'condition' => ['required', 'in:good,damaged'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'returned_at' => ['nullable', 'date'],
        ]);
        $record = DB::transaction(function () use ($data) {
            $rental = RentalModel::with('details')->lockForUpdate()->findOrFail($data['rental_id']);
            if (!in_array($rental->status, [RentalStatus::CONFIRMED, RentalStatus::ONGOING], true)) {
                throw ValidationException::withMessages(['rental_id' => ['Status penyewaan belum dapat dikembalikan.']]);
            }
            $returnedAt = isset($data['returned_at']) ? Carbon::parse($data['returned_at']) : now();
            $lateSeconds = max(0, $returnedAt->getTimestamp() - $rental->ends_at->getTimestamp());
            $lateHours = (int) ceil($lateSeconds / 3600);
            $rate = (int) ($rental->details->first()?->hourly_rate ?? 0);
            $fine = $lateHours * $rate;
            $record = ReturnRecord::create([
                'rental_id' => $rental->id, 'returned_at' => $returnedAt,
                'condition' => $data['condition'], 'late_hours' => $lateHours,
                'fine_amount' => $fine, 'notes' => $data['notes'] ?? null,
            ]);
            $rental->update(['status' => RentalStatus::COMPLETED]);
            foreach ($rental->details as $detail) {
                PlayStation::whereKey($detail->play_station_id)->update([
                    'status' => $data['condition'] === 'damaged' ? 'maintenance' : 'available',
                    'condition' => $data['condition'],
                ]);
            }
            return $record;
        });
        return response()->json(['success' => true, 'message' => 'Pengembalian diproses', 'data' => $record], 201);
    }
}
