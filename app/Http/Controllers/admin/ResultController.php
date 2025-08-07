<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\Prediction;
use Illuminate\Support\Facades\DB;
use App\Models\Prize;

class ResultController extends Controller
{
    public function uploadResult(Request $request)
    {
        try {
            $request->validate([
                'company_id' => 'required|exists:companies,id',
                'time_slot_id' => 'required|exists:time_slots,id',
                'result_number' => 'required|digits_between:4,5',
                'ticket_number' => 'required|string',
                'result_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            DB::beginTransaction();

            $filePath = null;
            if ($request->hasFile('result_file')) {
                $filePath = $request->file('result_file')->store('results', 'public');
            }

            $result = Result::create([
                'company_id' => $request->company_id,
                'time_slot_id' => $request->time_slot_id,
                'result_number' => $request->result_number,
                'ticket_number' => $request->ticket_number,
                'result_file' => $filePath,
            ]);

            // Step 1: Extract last 5 digits from full ticket number
            $digitsOnly = preg_replace('/\D/', '', $request->ticket_number);
            $lastFive = substr($digitsOnly, -5);

            // Step 2: Get all predictions to process
            $predictions = Prediction::where('company_id', $request->company_id)
                ->where('time_slot_id', $request->time_slot_id)
                ->where('result_status', 'pending')
                ->get();

            $winnerCount = 0;
            $totalPayout = 0;

            foreach ($predictions as $prediction) {
                $entry = $prediction->number_played;
                $length = strlen($entry);
                $comparePart = substr($lastFive, -$length);

                if ($entry === $comparePart) {
                    // Winner
                    $winAmount = $this->getPrizeAmount($length) * $prediction->quantity;
                    $prediction->result_status = 'win';
                    $prediction->result_amount = $winAmount;
                    DB::table('wallets')->where('user_id', $prediction->user_id)->increment('balance', $winAmount);
                    $winnerCount++;
                    $totalPayout += $winAmount;
                } else {
                    $prediction->result_status = 'lose';
                    $prediction->result_amount = 0;
                }

                $prediction->save();
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Result uploaded and processed successfully.',
                'data' => [
                    'result' => $result,
                    'winners' => $winnerCount,
                    'total_payout' => $totalPayout,
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Upload failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function getPrizeAmount($digitLength)
    {
        $mapping = [
            1 => '1-DIGIT',
            2 => '2-DIGIT',
            3 => '3-DIGIT',
            4 => '4-DIGIT',
            5 => '5-DIGIT',
        ];

        $digitType = $mapping[$digitLength] ?? null;

        if (!$digitType) {
            return 0;
        }

        $prize = Prize::where('digit_type', $digitType)
            ->where('status', 'active')
            ->orderByDesc('effective_from')
            ->first();

        return $prize?->win_amount ?? 0;
    }

}
