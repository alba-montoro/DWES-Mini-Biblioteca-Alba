<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Libro - Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Mini Biblioteca</a>
            <a href="{{ route('libro.index') }}" class="btn btn-outline-light btn-sm">Volver al listado</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Registrar Nuevo Libro</h4>
                    </div>

                    <div class="card-body">
                        <!-- Error general del bloque catch -->
                        @error('error')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        <form action="{{ route('libro.store') }}" method="POST">
                            @csrf

                            <!-- Autor (Clave foránea) -->
                            <div class="mb-3">
                                <label for="autor_id" class="form-label">Autor *</label>
                                <select class="form-select @error('autor_id') is-invalid @enderror"
                                        id="autor_id"
                                        name="autor_id"
                                        required>
                                    <option value="">-- Selecciona un autor --</option>
                                    @foreach($autores as $autor)
                                        <option value="{{ $autor->id }}" {{ old('autor_id') == $autor->id ? 'selected' : '' }}>
                                            {{ $autor->nombre }} {{ $autor->apellidos }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('autor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Título -->
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título *</label>
                                <input type="text"
                                       class="form-control @error('titulo') is-invalid @enderror"
                                       id="titulo"
                                       name="titulo"
                                       value="{{ old('titulo') }}"
                                       maxlength="200"
                                       required>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ISBN -->
                            <div class="mb-3">
                                <label for="isbn" class="form-label">ISBN *</label>
                                <input type="text"
                                       class="form-control @error('isbn') is-invalid @enderror"
                                       id="isbn"
                                       name="isbn"
                                       value="{{ old('isbn') }}"
                                       maxlength="13"
                                       placeholder="Ej: 9788437604947"
                                       required>
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <!-- Año de publicación -->
                                <div class="col-md-6 mb-3">
                                    <label for="anio_publicacion" class="form-label">Año de publicación *</label>
                                    <input type="number"
                                           class="form-control @error('anio_publicacion') is-invalid @enderror"
                                           id="anio_publicacion"
                                           name="anio_publicacion"
                                           value="{{ old('anio_publicacion') }}"
                                           min="1000"
                                           max="{{ date('Y') }}"
                                           required>
                                    @error('anio_publicacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Páginas (Opcional) -->
                                <div class="col-md-6 mb-3">
                                    <label for="paginas" class="form-label">Número de páginas</label>
                                    <input type="number"
                                           class="form-control @error('paginas') is-invalid @enderror"
                                           id="paginas"
                                           name="paginas"
                                           value="{{ old('paginas') }}"
                                           min="1">
                                    @error('paginas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sinopsis (Opcional) -->
                            <div class="mb-4">
                                <label for="sinopsis" class="form-label">Sinopsis</label>
                                <textarea class="form-control @error('sinopsis') is-invalid @enderror"
                                          id="sinopsis"
                                          name="sinopsis"
                                          rows="4"
                                          maxlength="2000">{{ old('sinopsis') }}</textarea>
                                @error('sinopsis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Botones -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('libro.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-success">Guardar Libro</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>