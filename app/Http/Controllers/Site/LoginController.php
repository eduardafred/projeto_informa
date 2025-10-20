<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view(view:'site.loginAlunos');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }
}
