<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use App\Models\User;
use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.index', [
            'autoresCount'  => Autor::count(),
            'librosCount'   => Libro::count(),
            'usersCount'    => User::count(),
            'adminCount'    => User::where('role', 'admin')->count(),
        ]);
    }
}
