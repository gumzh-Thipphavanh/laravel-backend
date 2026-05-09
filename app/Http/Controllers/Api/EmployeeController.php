<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Pagination (10 items per page)
        $employees = $query->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => $employees,
        ], 200, [], 0);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'nullable|date',
        ]);

        $employees = Employee::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Employee created successfully',
            'data' => $employees,
        ], 201, [], 0);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);

        if (! $employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employee not found',
            ], 404, [], 0);
        }

        return response()->json([
            'status' => 'success',
            'data' => $employee,
        ], 200, [], 0);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        if (! $employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employee not found',
            ], 404, [], 0);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:employees,email,'.$request->id,
            'position' => 'sometimes|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'nullable|date',
        ]);

        $employee->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Employee updated successfully',
            'data' => $employee,
        ], 200, [], 0);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        if (! $employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employee not found',
            ], 404, [], 0);
        }

        $employee->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Employee deleted successfully',
        ], 200, [], 0);
    }

    public function customQuery(Request $request)
    {
        // Get average salary by position
        $results = DB::select('
            SELECT
                position,
                COUNT(*) as total_employees,
                AVG(salary) as average_salary,
                MIN(salary) as min_salary,
                MAX(salary) as max_salary
            FROM employees
            GROUP BY position
            ORDER BY average_salary DESC
        ');

        return response()->json([
            'status' => 'success',
            'data' => $results,
        ], 200, [], 0);
    }
}
