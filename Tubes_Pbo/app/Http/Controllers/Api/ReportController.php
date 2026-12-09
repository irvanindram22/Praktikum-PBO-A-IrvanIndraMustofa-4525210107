<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RentalModel;
use App\Models\Payment;
use App\Models\PlayStation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $from = $request->query('from');
        $to = $request->query('to');
        $rentals = RentalModel::query()->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));
        return response()->json(['success' => true, 'message' => 'Laporan operasional', 'data' => [
            'total_transactions' => (clone $rentals)->count(),
            'completed_rentals' => (clone $rentals)->where('status', 'completed')->count(),
            'active_rentals' => (clone $rentals)->whereIn('status', ['confirmed', 'ongoing'])->count(),
            'revenue' => Payment::where('status', 'verified')->sum('amount'),
            'available_units' => PlayStation::where('status', 'available')->count(),
            'rented_units' => PlayStation::where('status', 'rented')->count(),
            'maintenance_units' => PlayStation::where('status', 'maintenance')->count(),
            'popular_units' => DB::table('rental_details')->select('play_station_id', DB::raw('COUNT(*) as rentals_count'))->groupBy('play_station_id')->orderByDesc('rentals_count')->limit(5)->get(),
        ]]);
    }
}
