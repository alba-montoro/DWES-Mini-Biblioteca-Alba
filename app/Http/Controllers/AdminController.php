<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Middleware\AdminMiddleware;

class AdminController extends Controller
{
    public function index(): View {
        return view('admin.index', [
            'autoresCount'  => Autor::count(),
            'librosCount'   => Libro::count(),
            'usersCount'    => User::count(),
            'adminCount'    => User::where('role', 'admin')->count()
        ]);
    }
}
