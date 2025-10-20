<?php

namespace App\Http\Controllers\Site\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuspUsuarioController extends Controller
{
    public function index()
    {
        return view(view:'site.admin.suspUsuario');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }
}
