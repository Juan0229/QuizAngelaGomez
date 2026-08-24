<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Author;
use App\Models\Editorial;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    public function usuariosConCopias()
    {
        $users = User::with('copies.book')->get();
        return response()->json($users);
    }

    public function autoresConLibros()
    {
        $authors = Author::with('books.editorial')->get();
        return response()->json($authors);
    }

    public function editorialesConLibros()
    {
        $editoriales = Editorial::with('books.copies')->get();
        return response()->json($editoriales);
    }
}
