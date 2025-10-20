<?php

namespace App\Http\Controllers\Site\Moderador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RelatoriosController extends Controller
{
    
    public function index()
    {
        return view(view:'site.moderadores.relatorios');
    }

}
