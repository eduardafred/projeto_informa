<?php

namespace App\Http\Controllers\Site\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Eixo;

class EixosControllerAdmin extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eixos = Eixo::all();        

        return view('site.admin.eixosPerguntas', ['eixos' => $eixos]);
    }

    public function update(Request $request)
    {
        $eixo_id = Eixo::find($request)
        $eixos = 
        
        $eixos->name = ''

        return view('site.admin.eixosPerguntas', ['eixos' => $eixos]);
    }

}
