<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class AutorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ordenarlos y listarlos
        $autores = Autor::withCount('Libro')
        -> orderBy('apellidos')
        -> orderBy('nombre')
        -> get();

        // Me lleva a su index
        return view('autor.index', ['autores'=>$autores]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('autor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('autor')->where(function ($query) use ($request) {
                    return $query->where('apellidos', $request->apellidos);
                }),
            ],
            'apellidos'        => ['required', 'string', 'max:150'],
            'nacionalidad'     => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
        ];

        $messages = [
            'nombre.required'           => 'El nombre del autor es obligatorio.',
            'nombre.string'             => 'El nombre debe ser una cadena de texto válida.',
            'nombre.max'                => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique'             => 'Ya existe un autor registrado con ese mismo nombre y apellidos.',

            'apellidos.required'        => 'Los apellidos del autor son obligatorios.',
            'apellidos.string'          => 'Los apellidos deben ser una cadena de texto válida.',
            'apellidos.max'             => 'Los apellidos no pueden superar los 150 caracteres.',

            'nacionalidad.string'       => 'La nacionalidad debe ser una cadena de texto válida.',
            'nacionalidad.max'          => 'La nacionalidad no puede superar los 60 caracteres.',

            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date'     => 'El formato de la fecha de nacimiento no es válido.',
            'fecha_nacimiento.before'   => 'La fecha de nacimiento debe ser anterior a hoy.',
        ];

        $request->validate($rules, $messages);

        try {
            autor::create($request->all());

            return redirect()->route('autor.index')
                ->with('success', 'Autor creado correctamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Ha ocurrido un error al guardar el autor.']);
        }
    }
    

   
}
