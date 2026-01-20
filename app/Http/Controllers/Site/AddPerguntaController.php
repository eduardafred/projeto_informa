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

        return view('site.alunos.addPergunta', ['eixos' => $eixos]);
    }

    public function store(StoreQuestionRequest $request)
    {
        $valitedData = $request->validated();

        $valitedData['user_id'] = auth()->id();

        Question::create($valitedData);

        $eixo = Eixo::find($valitedData['eixo_id']);

        return redirect()->route('eixo.show', $eixo->slug)->with('message', 'Pergunta criada com sucesso!');
    }
}
