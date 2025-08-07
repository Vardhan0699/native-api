<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;


class CompanyController extends Controller
{
    public function index()
    {
        try {
            $companies = Company::with('timeSlots')->get();
            return response()->json(['success' => true, 'data' => $companies]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to fetch companies', 
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $company = Company::with('timeSlots')->findOrFail($id);
            return response()->json(['success' => true, 'data' => $company]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Company not found', 'error' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'status' => 'required|in:active,inactive',
                'time_slots' => 'required|array|min:1',
                'time_slots.*' => 'required|date_format:H:i',
            ]);

            $company = Company::create([
                'name' => $request->name,
                'status' => $request->status,
            ]);

            foreach ($request->time_slots as $time) {
                // $company->timeSlots()->create(['time' => $time]);
                $formatted = \Carbon\Carbon::createFromFormat('H:i', $time)->format('H:i:s');
                $company->timeSlots()->create(['time' => $formatted]);
            }

            return response()->json(['success' => true, 'message' => 'Company created successfully']);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Company creation failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $company = Company::findOrFail($id);

            $request->validate([
                'name' => 'required|string',
                'status' => 'required|in:active,inactive',
                'time_slots' => 'sometimes|array|min:1',
                'time_slots.*' => 'required_with:time_slots|date_format:H:i',
            ]);

            $company->update([
                'name' => $request->name,
                'status' => $request->status,
            ]);

            if ($request->has('time_slots')) {
                $company->timeSlots()->delete();

                foreach ($request->time_slots as $time) {
                    // $company->timeSlots()->create(['time' => $time]);
                    $formatted = \Carbon\Carbon::createFromFormat('H:i', $time)->format('H:i:s');
                    $company->timeSlots()->create(['time' => $formatted]);
                }
            }

            return response()->json(['success' => true, 'message' => 'Company updated successfully']);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Company update failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $company = Company::findOrFail($id);
            $company->timeSlots()->delete();
            $company->delete();

            return response()->json(['success' => true, 'message' => 'Company deleted']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Deletion failed', 'error' => $e->getMessage()], 500);
        }
    }
}
