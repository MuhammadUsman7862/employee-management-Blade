<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    private function allEmployees()
    {
        return session('employees', [
            1 => ['id' => 1, 'name' => 'Ali Khan', 'email' => 'ali@example.com', 'phone' => '0300-1111111', 'position' => 'Developer', 'department' => 'IT', 'status' => 'Active'],
            2 => ['id' => 2, 'name' => 'Sara Ahmed', 'email' => 'sara@example.com', 'phone' => '0300-2222222', 'position' => 'Designer', 'department' => 'Marketing', 'status' => 'Active'],
            3 => ['id' => 3, 'name' => 'Usman Raza', 'email' => 'usman@example.com', 'phone' => '0300-3333333', 'position' => 'Manager', 'department' => 'HR', 'status' => 'Inactive'],
        ]);
    }

    private function rules()
    {
        return [
            'name'       => 'required|min:3|max:50',
            'email'      => 'required|email',
            'phone'      => 'required|min:7|max:20',
            'position'   => 'required|max:50',
            'department' => 'required|in:IT,HR,Marketing,Finance',
            'status'     => 'required|in:Active,Inactive,On Leave',
        ];
    }

    public function dashboard()
    {
        $employees = $this->allEmployees();

        return view('dashboard', [
            'total'    => count($employees),
            'active'   => collect($employees)->where('status', 'Active')->count(),
            'inactive' => collect($employees)->where('status', '!=', 'Active')->count(),
        ]);
    }

    public function index()
    {
        $employees = $this->allEmployees();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $employees = $this->allEmployees();
        $id = count($employees) ? max(array_keys($employees)) + 1 : 1;
        $employees[$id] = ['id' => $id] + $data;
        session(['employees' => $employees]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully.');
    }

    public function show($id)
    {
        $employee = $this->allEmployees()[$id] ?? null;

        if (!$employee) {
            return redirect()->route('employees.index')->with('error', 'Employee not found.');
        }

        return view('employees.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee = $this->allEmployees()[$id] ?? null;

        if (!$employee) {
            return redirect()->route('employees.index')->with('error', 'Employee not found.');
        }

        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $employees = $this->allEmployees();

        if (!isset($employees[$id])) {
            return redirect()->route('employees.index')->with('error', 'Employee not found.');
        }

        $data = $request->validate($this->rules());
        $employees[$id] = ['id' => (int) $id] + $data;
        session(['employees' => $employees]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy($id)
    {
        $employees = $this->allEmployees();

        if (!isset($employees[$id])) {
            return redirect()->route('employees.index')->with('error', 'Employee not found.');
        }

        unset($employees[$id]);
        session(['employees' => $employees]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}