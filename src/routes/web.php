<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;

Route::view('/', 'landing.index')->name('home');

Route::view('/services', 'landing.services')->name('services');

Route::view('/contact', 'landing.contact')->name('contact');


Route::get('/crear-empleado', function () {

    $empleado = Employee::find(1);

    if ($empleado) {
        return 'El empleado ya existe en la base de datos.';
    }

    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Paco',
        'emp_lastname' => 'Martin Lopera',
        'emp_birth_date' => '1995-05-19',
        'emp_hire_date' => '2023-01-10',
        'salary' => 2900.50
    ]);

    return 'Empleado insertado correctamente.';
});

Route::get('/employees/by-id', [EmployeeController::class, 'byId'])
    ->name('employees.byId');

Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])
    ->name('employees.byLastName');

Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])
    ->name('employees.starts');

Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])
    ->name('employees.born');

Route::resource('product', ProductController::class);