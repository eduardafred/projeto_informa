<?php

namespace App\Http\Controllers\Site\Moderador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListaPerguntasController extends Controller
{
    public function index()
    {
        return view(view:'site.moderadores.listaPerguntas');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }
}
