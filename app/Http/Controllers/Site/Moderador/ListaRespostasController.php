<?php

namespace App\Http\Controllers\Site\Moderador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListaRespostasController extends Controller
{
    public function index()
    {
        return view(view:'site.moderadores.listaRespostas');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }
}
