<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Http\Resources\EmployeeResource;

class EmployeeController extends Controller
{
    public function index(Request $request)
{
    $query = Employee::with(['designation','department','knowledgeLevel']);

    // Search by name
    if ($request->name) {
        $query->where('name_english', 'like', '%' . $request->name . '%');
    }

    // Filter by designation
    if ($request->designation_id) {
        $query->where('designation_id', $request->designation_id);
    }

    // Filter by department
    if ($request->department_id) {
        $query->where('department_id', $request->department_id);
    }

    // Filter by status
    if ($request->status) {
        $query->where('status', $request->status);
    }

    // Sorting
    $sortField = $request->input('sort_by', 'created_at');
$sortOrder = $request->input('sort_order', 'desc');

    $allowedSortFields = ['name_english', 'created_at', 'status'];

    if (in_array($sortField, $allowedSortFields)) {
        $query->orderBy($sortField, $sortOrder);
    }

    return EmployeeResource::collection(
        $query->paginate(10)
    );
}


    public function store(Request $request)
{
    $validated = $request->validate([
        'emp_id' => 'required|unique:employees',
        'name_english' => 'required|string|max:255',
        'designation_id' => 'required|exists:designations,id',
        'category' => 'required|in:Gazetted,Non-Gazetted'
    ]);

    $employee = Employee::create($validated);

    return new EmployeeResource($employee);
}

    public function show($id)
{
    $employee = Employee::with(['designation','department','trainings'])->findOrFail($id);

    return new EmployeeResource($employee);
}

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

       return new EmployeeResource($employee);
    }

    public function destroy($id)
    {
        Employee::destroy($id);

        return response()->json([
            'message' => 'Employee Deleted'
        ]);
    }
    
}