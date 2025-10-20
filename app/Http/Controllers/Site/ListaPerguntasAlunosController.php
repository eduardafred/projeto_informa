<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ListaPerguntasAlunosController extends Controller
{
    public function index()
    {
        return view(view:'site.alunos.listaPerguntasAlunos');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }
}
