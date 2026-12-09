<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Libros - Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Mini Biblioteca</a>
            <div>
                <a href="{{ url('/admin') }}" class="btn btn-outline-light btn-sm me-2">Panel Admin</a>
                <a href="{{ route('autor.index') }}" class="btn btn-outline-light btn-sm">Autores</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Cabecera y botón de crear -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Listado de Libros</h1>
            <a href="{{ route('libro.create') }}" class="btn btn-success">+ Nuevo Libro</a>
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

        <!-- Tabla de libros -->
        <div class="card shadow-sm">
            <div class="card-body">
                @if($libros->isEmpty())
                    <p class="text-muted text-center my-4">No hay libros registrados todavía.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Título</th>
                                    <th>Autor</th>
                                    <th>ISBN</th>
                                    <th>Año</th>
                                    <th>Páginas</th>
                                    <th>Sinopsis</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($libros as $libro)
                                    <tr>
                                        <td>{{ $libro->id }}</td>
                                        <td class="fw-bold">{{ $libro->titulo }}</td>
                                        <td>{{ $libro->autor->nombre }} {{ $libro->autor->apellidos }}</td>
                                        <td>{{ $libro->isbn }}</td>
                                        <td>{{ $libro->anio_publicacion }}</td>
                                        <td>{{ $libro->paginas ?? '-' }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($libro->sinopsis, 50) ?? 'Sin sinopsis' }}</td>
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