<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
use Illuminate\Support\Facades\Auth;

class SalaryController extends Controller
{
    private const ALLOWED_UPDATE_KEYS = ['name', 'email', 'salary_local', 'salary_euro', 'commission'];

    // Store a new user salary record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'salary_local' => 'required|numeric|min:0',
            // 'salary_euro' => 'nullable|numeric|min:0',
            // 'commission' => 'nullable|numeric|min:0',
        ]);

        // sanitize input
        $validated['name'] = strip_tags(trim($validated['name']));
        $validated['email'] = strtolower(trim($validated['email']));
        $validated['salary_local'] = floatval($validated['salary_local']);

        $isAdmin = Auth::check() && Auth::user()->is_admin;

        // if (!$isAdmin) {
        //     // Users cannot set salary_euro or commission
        //     $validated['salary_euro'] = 0.0;
        //     $validated['commission'] = 500;
        // } else {
        //     $validated['salary_euro'] = isset($validated['salary_euro']) ? floatval($validated['salary_euro']) : 0.0;
        //     $validated['commission'] = isset($validated['commission']) ? floatval($validated['commission']) : 500.00;
        // }

        // update or create record
        $salary = Salary::updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'salary_local' => $validated['salary_local'],
            ]
        );

        return response()->json([
            'message' => 'Salary record created successfully',
            'data' => $salary
        ], 201);
    }

    // Admin: View all salaries
    public function index()
    {
        $salaries = Salary::all();
        return response()->json([
            'message' => 'Salary records fetched successfully',
            'data' => $salaries
        ]);
    }

    // Admin update salaries & commission record
    public function update(Request $request, $id)
    {
        $salary = Salary::findOrFail($id);

        // detect any unexpected keys in the request
        $unexpectedKeys = array_diff(array_keys($request->all()), self::ALLOWED_UPDATE_KEYS);
        if (!empty($unexpectedKeys)) {
            return response()->json(['message' => 'Invalid fields: ' . implode(', ', $unexpectedKeys)], 422);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:salaries,email,' . $salary->id,
            'salary_local' => 'sometimes|required|numeric|min:0',
            'salary_euro' => 'sometimes|required|numeric|min:0',
            'commission' => 'sometimes|nullable|numeric',
        ]);

        // sanitize fields if they exist
        if (isset($validated['name'])) {
            $validated['name'] = strip_tags(trim($validated['name']));
        }
        if (isset($validated['email'])) {
            $validated['email'] = strtolower(trim($validated['email']));
        }
        if (isset($validated['salary_local'])) {
            $validated['salary_local'] = floatval($validated['salary_local']);
        }
        if (isset($validated['salary_euro'])) {
            $validated['salary_euro'] = floatval($validated['salary_euro']);
        }
        if (isset($validated['commission'])) {
            $validated['commission'] = floatval($validated['commission']);
        }

        $salary->update($validated);

        return response()->json([
            'message' => 'Salary record updated successfully',
            'data' => $salary
        ], 200);
    }

    public function destroy($id)
    {
        $id = intval($id);
        $salary = Salary::find($id);

        if (!$salary) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        try {
            $salary->delete();
            return response()->json(['message' => 'Salary record deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting salary record: ', 'error' => $e->getMessage()], 500);
        }
    }
}
