<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Autores - Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Mini Biblioteca</a>
            <div>
                <a href="{{ url('/admin') }}" class="btn btn-outline-light btn-sm me-2">Panel Admin</a>
                <a href="{{ route('libro.index') }}" class="btn btn-outline-light btn-sm">Libros</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Cabecera y botón de crear -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Listado de Autores</h1>
            <a href="{{ route('autor.create') }}" class="btn btn-primary">+ Nuevo Autor</a>
        </div>

        <!-- Mensajes de éxito o error -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Tabla de autores -->
        <div class="card shadow-sm">
            <div class="card-body">
                @if($autores->isEmpty())
                    <p class="text-muted text-center my-4">No hay autores registrados todavía.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Apellidos</th>
                                    <th>Nacionalidad</th>
                                    <th>Fecha de nacimiento</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($autores as $autor)
                                    <tr>
                                        <td>{{ $autor->id }}</td>
                                        <td>{{ $autor->nombre }}</td>
                                        <td>{{ $autor->apellidos }}</td>
                                        <td>{{ $autor->nacionalidad ?? 'No especificada' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($autor->fecha_nacimiento)->format('d/m/Y') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('autores.show', $autor->id) }}" class="btn btn-info btn-sm text-white">Ver</a>
                                            <a href="{{ route('autores.edit', $autor->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                            
                                            <form action="{{ route('autores.destroy', $autor->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que quieres eliminar este autor?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

</body>
</html>