<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubCadastroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view(view:'site.subCadastro');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }

}
