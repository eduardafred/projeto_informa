<?php

namespace App\Http\Controllers\Site\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEixoRequest;
use App\Models\User;
use App\Models\Eixo;

class AddEixoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view(view:'site.admin.addEixo');
    }

     public function store(StoreEixoRequest $request)
    {
        $valitedData = $request->validated();

        $dadosParaCriar = array_merge($valitedData, [
            'user_id' => User::first()->_id,        
        ]);

        Eixo::create($dadosParaCriar);

        return redirect()->route('site.eixosPerguntas')->with('message', 'Eixo adicionado com sucesso!');
        }
}
