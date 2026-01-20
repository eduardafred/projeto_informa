<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Eixo;
use App\Models\Question;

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
     Display the specified resource.*/ 

    public function show(Request $request, string $slug)
    {
        $eixo = Eixo::where('slug', $slug)->firstOrFail();

        $search = $request->input('search');

        $query = Question::where('eixo_id', $eixo->_id)->with('user');

        $query->when($search, function ($query) use ($search) {
            $query->where('content', 'like', '%'.$search.'%');
        });

        $questions = $query->with('user')->latest()->get();

        return view('site.alunos.listaPerguntasAlunos', [
            'eixo' => $eixo, 
            'questions' => $questions,
            'search' => $search
        ]);
    }

    public function showQuestion(Question $question){
        
        $question->load('replies.user');

        return view('site.alunos.listaRespostasAlunos', ['question' => $question]);
    }

}
