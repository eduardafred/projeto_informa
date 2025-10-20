<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EixosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view(view:'site.admin.eixosPerguntas');
    }

    /*
     Display the specified resource.
    public function show($slug)
    {
        return view('site.eixos.show', ['slug' => $slug]);
    }*/

}
