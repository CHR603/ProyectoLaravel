
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de empleados</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h1 {
            color: #a60631;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #e8e8e8;
        }

        tr:nth-child(even) {
            background-color: #e8e5e5;
        }
    </style>
</head>
<body>

    <h1>Listado de empleados</h1>

    <p>Total de empleados: {{ $employees->count() }}</p>

    @if ($employees->isEmpty())

        <p>No hay empleados que cumplan el criterio.</p>

    @else

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{ \Carbon\Carbon::parse($employee->emp_birth_date)->age }}</td>
                        <td>{{ \Carbon\Carbon::parse($employee->emp_hire_date)->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

</body>
</html>
