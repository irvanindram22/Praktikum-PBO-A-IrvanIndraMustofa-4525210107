<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\RentalModel;
use App\Enums\RentalStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'customer', 403);

        $data = $request->validate([
            'rental_id' => ['required', 'exists:rentals,id'],
            'method' => ['required', 'in:cash,bank_transfer,qris_simulation'],
            'amount' => ['required', 'integer', 'min:1'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        $payment = DB::transaction(function () use ($data, $request) {
            $rental = RentalModel::lockForUpdate()
                ->findOrFail($data['rental_id']);

            abort_if(
                $rental->customer_id !== $request->user()->id,
                403
            );

            if ($rental->status !== RentalStatus::PENDING) {
                throw ValidationException::withMessages([
                    'rental_id' => [
                        'Penyewaan tidak dapat dibayar pada status ini.'
                    ],
                ]);
            }

            if ($data['amount'] !== $rental->total_amount) {
                throw ValidationException::withMessages([
                    'amount' => [
                        'Nominal pembayaran harus sama dengan tagihan.'
                    ],
                ]);
            }

            if ($rental->payments()->exists()) {
                throw ValidationException::withMessages([
                    'rental_id' => [
                        'Pembayaran untuk penyewaan ini sudah tercatat.'
                    ],
                ]);
            }

            return Payment::create([
                ...$data,
                'status' => 'pending',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran tercatat dan menunggu verifikasi admin',
            'data' => $payment,
        ], 201);
    }

    public function verify(Request $request, int $payment)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $result = DB::transaction(function () use ($payment) {
            $item = Payment::lockForUpdate()->findOrFail($payment);
            $rental = RentalModel::lockForUpdate()->findOrFail($item->rental_id);

            abort_if($item->status !== 'pending', 422, 'Pembayaran sudah diproses.');

            $item->update(['status' => 'verified']);

            if ($rental->status === RentalStatus::PENDING) {
                $rental->update(['status' => RentalStatus::CONFIRMED]);
            }

            return $item->refresh();
        });

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran diverifikasi',
            'data' => $result,
        ]);
    }
}
