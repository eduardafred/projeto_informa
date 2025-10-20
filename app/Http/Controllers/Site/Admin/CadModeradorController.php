<?php

namespace App\Http\Controllers\Site\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CadModeradorController extends Controller
{
    public function index()
    {
        return view(view:'site.admin.cadModerador');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }

}
