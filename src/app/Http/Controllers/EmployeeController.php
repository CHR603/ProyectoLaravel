<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // Listado ordenado por ID ascendente
    public function byId()
    {
        $employees = Employee::orderBy('emp_id', 'asc')->get();

        return view('employees.index', compact('employees'));
    }

    // Listado ordenado por apellidos y nombre
    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname', 'asc')
                            ->orderBy('emp_firstname', 'asc')
                            ->get();

        return view('employees.index', compact('employees'));
    }

    // Empleados cuyo apellido empieza por A
    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'LIKE', 'A%')
                            ->orderBy('emp_lastname', 'asc')
                            ->orderBy('emp_firstname', 'asc')
                            ->get();

        return view('employees.index', compact('employees'));
    }

    // Empleados nacidos en 1990
    public function bornIn()
    {
        $employees = Employee::where('emp_birth_date', '>=', '1990-01-01')
                    ->where('emp_birth_date', '<=', '1990-12-31')
                    ->orderBy('emp_lastname', 'asc')
                    ->orderBy('emp_firstname', 'asc')
                    ->get();

        return view('employees.index', compact('employees'));
    }
}