<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuestionRequest;
use App\Models\Question;
use App\Models\User;
use App\Models\Eixo;

class AddPerguntaController extends Controller
{
    public function create()
    {
        $eixos = Eixo::orderBy('name')->get();

        // 3. Retorna a view e passa a variável 'eixos' para ela
        return view('site.alunos.addPergunta', ['eixos' => $eixos]);
    }

    public function store(StoreQuestionRequest $request)
    {
        $valitedData = $request->validated();

        $dadosParaCriar = array_merge($valitedData, [
            'user_id' => User::first()->_id,        
        ]);

        Question::create($dadosParaCriar);

        return redirect()->route('site.listaPerguntasAlunos')->with('message', 'Pergunta criada com sucesso!');
        }
}
