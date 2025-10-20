<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResponderFormularioController extends Controller
{
    public function index()
    {
        return view(view:'site.alunos.responderForm');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }
}
