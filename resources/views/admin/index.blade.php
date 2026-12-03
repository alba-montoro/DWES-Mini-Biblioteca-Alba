<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.index') }}">Panel de Administración</a>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm">Volver a la web</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Cerrar sesión</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4">Resumen de la Biblioteca</h1>

        <!-- Tarjetas de estadísticas -->
        <div class="row g-4">
            <!-- Autores -->
            <div class="col-md-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body">
                        <h5 class="card-title">Autores</h5>
                        <p class="card-text display-4 fw-bold">{{ $autoresCount }}</p>
                    </div>
                </div>
            </div>

            <!-- Libros -->
            <div class="col-md-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body">
                        <h5 class="card-title">Libros</h5>
                        <p class="card-text display-4 fw-bold">{{ $librosCount }}</p>
                    </div>
                </div>
            </div>

            <!-- Usuarios totales -->
            <div class="col-md-3">
                <div class="card text-white bg-info h-100">
                    <div class="card-body">
                        <h5 class="card-title">Usuarios</h5>
                        <p class="card-text display-4 fw-bold">{{ $usersCount }}</p>
                    </div>
                </div>
            </div>

            <!-- Administradores -->
            <div class="col-md-3">
                <div class="card text-white bg-warning h-100">
                    <div class="card-body">
                        <h5 class="card-title">Administradores</h5>
                        <p class="card-text display-4 fw-bold">{{ $adminCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accesos rápidos -->
        <div class="mt-5">
            <h4>Gestión rápida</h4>
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('autor.index') }}" class="btn btn-outline-primary">Gestionar Autores</a>
                <a href="{{ route('libro.index') }}" class="btn btn-outline-success">Gestionar Libros</a>
            </div>
        </div>
    </div>

</body>
</html>