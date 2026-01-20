<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReplyRequest;
use App\Models\Reply;
use App\Models\Question;
use App\Models\User;

class AddRespostaController extends Controller
{
    public function index(Question $question)
    {
        return view('site.alunos.addResposta', ['question' => $question]);
    }

    public function store(StoreReplyRequest $request, Question $question)
    {
        $valitedData = $request->validated();
        
        $valitedData['user_id'] = auth()->id();

        $dadosParaCriar = array_merge($valitedData, [
            'content' => $valitedData['content'],
            'question_id' => $question->_id,     
        ]);

        Reply::create($dadosParaCriar);

        return redirect()->route('question.show', $question->_id)->with('message', 'Resposta adicionada com sucesso!');
    }
}
