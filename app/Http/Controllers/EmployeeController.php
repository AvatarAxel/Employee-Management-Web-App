<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
        public function index(){
        $employees = Employee::latest()->get();
        return Inertia::render('employees/Index', compact('employees'));
    }

    public function create(){
        return Inertia::render('employees/Create', []);
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'name' => 'required|string|max:60',
                'phone_number' => 'required|string|max:10',
                'email' => 'required|email|max:50|unique:employees,email',
                'street' => 'required|string|max:30',
                'street_number' => 'required|string|max:6',
                'neighborhood' => 'required|string|max:40',
                'postal_code'=> 'required|string|max:5',
                'city'=> 'required|string|max:25',
                'state'=> 'required|string|max:30',
                'country'=> 'required|string|max:30',
                'department' => 'required|string|max:50',
                'position'=> 'required|string|max:50',
                'start_date' => 'required|date',
                'status' => 'required|boolean',
            ],
            [
                'email.unique' => 'Este correo ya se encuentra registrado',
            ]
        );

        Employee::create($data);

        return redirect()
            ->route('employees.index')
            ->with('message', 'Empleado registrado con éxito');
    }


    public function edit(Employee $employee){
        return Inertia::render('employees/Edit', compact('employee'));
    }

    public function update (Request $request, Employee $employee) {
        $request->validate([
            'name' => 'required|string|max:60',
            'phone_number' => 'required|string|max:10',
            'email' => 'required|string|max:50',
            'street' => 'required|string|max:30',
            'street_number' => 'required|string|max:6',
            'neighborhood' => 'required|string|max:40',
            'postal_code'=> 'required|string|max:5',
            'city'=> 'required|string|max:25',
            'state'=> 'required|string|max:30',
            'country'=> 'required|string|max:30',
            'department' => 'required|string|max:50',
            'position'=> 'required|string|max:50',
            'start_date' => 'required|date',
            'status' => 'required|boolean',
        ]);

        $employee->update([
            'name' => $request ->input('name'),
            'phone_number' => $request ->input('phone_number'),
            'email' => $request ->input('email'),
            'street' => $request ->input('street'),
            'street_number' => $request ->input('street_number'),
            'neighborhood' => $request ->input('neighborhood'),
            'postal_code' => $request ->input('postal_code'),
            'city' => $request ->input('city'),
            'state' => $request ->input('state'),
            'country' => $request ->input('country'),
            'department' => $request ->input('department'),
            'position' => $request ->input('position'),
            'start_date' => $request ->input('start_date'),
            'status' => $request ->input('status'),
        ]);

        return redirect()->route('employees.index')->with('message', 'Empleado actualizado con éxito');
    }

    public function destroy(Employee $employee){
        $employee->delete();
        return redirect()->route('employees.index')->with('message', 'Empleado eliminado con éxito');
    }
}
