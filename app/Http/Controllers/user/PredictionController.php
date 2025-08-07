<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prediction;

class PredictionController extends Controller
{
    public function storePrediction(Request $request)
    {
        try {
            $request->validate([
                'user_id'       => 'required|exists:users,id',
                'company_id'    => 'required|exists:companies,id',
                'time_slot_id'  => 'required|exists:time_slots,id',
                'number_played' => 'required|string|max:10',
                'quantity'      => 'required|integer|min:1',
                'amount'        => 'required|numeric|min:0',
            ]);

            $prediction = Prediction::create([
                'user_id'       => $request->user_id,
                'company_id'    => $request->company_id,
                'time_slot_id'  => $request->time_slot_id,
                'number_played' => $request->number_played,
                'quantity'      => $request->quantity,
                'amount'        => $request->amount,
                'result_status' => 'pending',
                'result_amount' => 0,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Prediction saved successfully.',
                'data' => $prediction
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to save prediction.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
