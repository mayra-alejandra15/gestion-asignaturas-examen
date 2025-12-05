<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Asignaturas</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Asignaturas registradas en la base de datos</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Nivel</th>
                    <th>Fecha creación</th>
                </tr>
            </thead>
            <tbody>
                @foreach($asignaturas as $asig)
                <tr>
                    <td>{{ $asig->id }}</td>
                    <td>{{ $asig->nombre }}</td>
                    <td>{{ $asig->nivel }}</td>
                    <td>{{ $asig->created_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>