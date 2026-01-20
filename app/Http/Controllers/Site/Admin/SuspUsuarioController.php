<?php

namespace App\Http\Controllers\Site\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class SuspUsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::all();

        return view('site.admin.suspUsuario', ['usuarios' => $usuarios]);
    }

}
