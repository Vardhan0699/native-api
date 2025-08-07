<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Prize;
use App\Models\PrizeLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PrizeController extends Controller
{
    public function show()
    {
        try {
            $admin = Auth::guard('sanctum')->user();
            if (!$admin) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated token.'], 401);
            }

            return response()->json([
                'success' => true,
                'data' => Prize::all()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch prizes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            if (!auth('sanctum')->check()) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated token.'], 401);
            }

            $request->validate([
                'prizes' => 'required|array'
            ]);

            foreach ($request->prizes as $data) {
                $prize = Prize::where('digit_type', $data['digit_type'])->first();
                if ($prize) {
                    PrizeLog::create([
                        'prize_id' => $prize->id,
                        'changed_by' => auth('sanctum')->id(),
                        'old_value' => json_encode($prize->only(['entry_fee', 'win_amount'])),
                        'new_value' => json_encode([
                            'entry_fee' => $data['entry_fee'],
                            'win_amount' => $data['win_amount'],
                        ]),
                        'change_date' => now()
                    ]);
                    $prize->update([
                        'entry_fee' => $data['entry_fee'],
                        'win_amount' => $data['win_amount'],
                        'effective_from' => now()
                    ]);
                }
            }

            return response()->json(['success' => true, 'message' => 'Prize data updated']);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Update failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateSingle(Request $request, $id)
    {
        try {
            $admin = Auth::guard('sanctum')->user();

            if (!$admin) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated token.'], 401);
            }

            $request->validate([
                'entry_fee' => 'required|numeric|min:0',
                'win_amount' => 'required|numeric|min:0',
            ]);

            $prize = Prize::findOrFail($id);

            $old = [
                'entry_fee' => $prize->entry_fee,
                'win_amount' => $prize->win_amount,
            ];

            $prize->update([
                'entry_fee' => $request->entry_fee,
                'win_amount' => $request->win_amount,
                'effective_from' => now()->toDateString(),
            ]);

            PrizeLog::create([
                'prize_id' => $prize->id,
                'changed_by' => auth('sanctum')->id(),
                'old_value' => json_encode($old),
                'new_value' => json_encode([
                    'entry_fee' => $request->entry_fee,
                    'win_amount' => $request->win_amount,
                ]),
                'change_date' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Prize updated successfully',
                'data' => $prize
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Update failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function history()
    {
        try {
            if (!auth('sanctum')->check()) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated token.'], 401);
            }

            $logs = PrizeLog::with('prize')->latest()->get();

            return response()->json([
                'success' => true,
                'data' => $logs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch history',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
