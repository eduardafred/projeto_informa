<?php

namespace App\Http\Controllers\Site\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuspPerguntaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view(view:'site.admin.suspPerguntas');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }
}
