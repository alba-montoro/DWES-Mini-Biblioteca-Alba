<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         // Ordenarlos y listarlos
        $libros = Libro::with('Autor')
        -> orderBy('titulo')
        -> get();

        // Me lleva a su index
        return view('libro.index', ['libros'=>$libros]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $autores = autor::orderBy('apellidos')->get();

        return view('libro.create', ['autores' => $autores]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : RedirectResponse
    {
        $rules = [
            'autor_id'         => ['required', 'integer', 'exists:autor,id'],
            'titulo'           => ['required', 'string', 'max:200'],
            'isbn'             => ['required', 'string', 'max:13', 'unique:libro,isbn'],
            'anio_publicacion' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'paginas'          => ['nullable', 'integer', 'min:1'],
            'sinopsis'         => ['nullable', 'string', 'max:2000'],
        ];

        $messages = [
            'autor_id.required'         => 'Debes seleccionar un autor.',
            'autor_id.integer'          => 'El identificador del autor no es válido.',
            'autor_id.exists'           => 'El autor seleccionado no existe en la base de datos.',

            'titulo.required'           => 'El título del libro es obligatorio.',
            'titulo.string'             => 'El título debe ser una cadena de texto válida.',
            'titulo.max'                => 'El título no puede superar los 200 caracteres.',

            'isbn.required'             => 'El ISBN es obligatorio.',
            'isbn.string'               => 'El ISBN debe ser una cadena de texto válida.',
            'isbn.max'                  => 'El ISBN no puede superar los 13 caracteres.',
            'isbn.unique'               => 'Ya existe un libro registrado con este ISBN.',

            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer'  => 'El año de publicación debe ser un número entero.',
            'anio_publicacion.min'      => 'El año de publicación debe ser igual o posterior a 1000.',
            'anio_publicacion.max'      => 'El año de publicación no puede ser posterior al año actual.',

            'paginas.integer'           => 'El número de páginas debe ser un número entero.',
            'paginas.min'               => 'El libro debe tener al menos 1 página.',

            'sinopsis.string'           => 'La sinopsis debe ser una cadena de texto válida.',
            'sinopsis.max'              => 'La sinopsis no puede superar los 2000 caracteres.',
        ];

        $request->validate($rules, $messages);

        try {
            Libro::create($request->all());

            return redirect()->route('libro.index')
                ->with('success', 'Libro creado correctamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Ha ocurrido un error al guardar el libro.']);
        }
    }

    
}
