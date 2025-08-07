<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\TimeSlot;
use Illuminate\Validation\ValidationException;

class TimeSlotController extends Controller
{
    public function store(Request $request, $id)
    {
        try {
            $request->validate([
                'time' => 'required|date_format:H:i',
            ]);

            $company = Company::findOrFail($id);
            $company->timeSlots()->create(['time' => $request->time]);

            return response()->json(['success' => true, 'message' => 'Time slot added']);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Time slot creation failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $slot = TimeSlot::findOrFail($id);
            $slot->delete();

            return response()->json(['success' => true, 'message' => 'Time slot deleted']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Time slot deletion failed', 'error' => $e->getMessage()], 500);
        }
    }
}
