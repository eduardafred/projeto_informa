<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\EixosController;
use App\Http\Controllers\Site\AddPerguntaController;
use App\Http\Controllers\Site\AddRespostaController;
use App\Http\Controllers\Site\ListaPerguntasAlunosController;
use App\Http\Controllers\Site\ListaRespostasAlunosController;
use App\Http\Controllers\Site\SubCadastroController;
use App\Http\Controllers\Site\LoginController;
use App\Http\Controllers\Site\LoginAdminController;
use App\Http\Controllers\Site\ResponderFormularioController;
use App\Http\Controllers\Site\Moderador\VerifSubmissaoController;
use App\Http\Controllers\Site\Moderador\RelatoriosController;
use App\Http\Controllers\Site\Moderador\ListaPerguntasController;
use App\Http\Controllers\Site\Moderador\ListaRespostasController;
use App\Http\Controllers\Site\Admin\EixosControllerAdmin;
use App\Http\Controllers\Site\Admin\AddEixoController;
use App\Http\Controllers\Site\Admin\SuspPerguntaController;
use App\Http\Controllers\Site\Admin\SuspUsuarioController;
use App\Http\Controllers\Site\Admin\FormConteudoController;
use App\Http\Controllers\Site\Admin\ResultFormController;
use App\Http\Controllers\Site\Admin\RespFormController;
use App\Http\Controllers\Site\Admin\CadModeradorController;
use App\Http\Controllers\DashboardController;
use App\Livewire\Actions\Logout;




//Login
Route::get('loginAlunos', [LoginController::class, 'index'])->name('site.loginAlunos');  
Route::post('loginAlunos', [LoginController::class, 'form'])->name('site.loginAlunos.form');

Route::get('loginAdmin', [LoginAdminController::class, 'index'])->name('site.loginAdmin');  
Route::post('loginAdmin', [LoginAdminController::class, 'form'])->name('site.loginAdmin.form');
/*

//Alunos
Route::get('listaPerguntasAlunos', [ListaPerguntasAlunosController::class, 'index'])->name('site.listaPerguntasAlunos');  
Route::get('listaRespostasAlunos', [ListaRespostasAlunosController::class, 'index'])->name('site.listaRespostasAlunos'); 

Route::get('subCadastro', [SubCadastroController::class, 'index'])->name('site.subCadastro');
Route::post('subCadastro', [SubCadastroController::class, 'form'])->name('site.subCadastro.form');

Route::get('addPergunta', [AddPerguntaController::class, 'create'])->name('site.addPergunta');
Route::post('addPergunta', [AddPerguntaController::class, 'store'])->name('site.addPergunta.form');

Route::get('addResposta', [AddRespostaController::class, 'index'])->name('site.addResposta');
Route::post('addResposta', [AddRespostaController::class, 'form'])->name('site.addResposta.form');

Route::get('responderFormulario', [ResponderFormularioController::class, 'index'])->name('site.responderFormulario');  
Route::post('responderFormulario', [ResponderFormularioController::class, 'form'])->name('site.responderFormulario.form');

//Moderadores
Route::get('verifSubmissoes', [VerifSubmissaoController::class, 'index'])->name('site.verifSubmissoes');

Route::get('relatorios', [RelatoriosController::class, 'index'])->name('site.relatorios');

Route::get('listaPerguntas', [ListaPerguntasController::class, 'index'])->name('site.listaPerguntas');  
Route::get('listaRespostas', [ListaRespostasController::class, 'index'])->name('site.listaRespostas'); 


//Admin 
Route::get('resultForm', ResultFormController::class)->name('site.resultForm');
Route::get('eixosPerguntasAdmin', [EixosControllerAdmin::class, 'index'])->name('site.eixosPerguntas');

Route::get('addEixo', [AddEixoController::class, 'index'])->name('site.AddEixo');
Route::post('addEixo', [AddEixoController::class, 'store'])->name('site.AddEixo.form');

Route::get('suspPergunta', [SuspPerguntaController::class, 'index'])->name('site.SuspPergunta');
Route::post('suspPergunta', [SuspPerguntaController::class, 'form'])->name('site.SuspPergunta.form');

Route::get('suspUsuario', [SuspUsuarioController::class, 'index'])->name('site.SuspUsuario');
Route::post('suspUsuario', [SuspUsuarioController::class, 'form'])->name('site.SuspUsuario.form');

Route::get('formConteudo', [FormConteudoController::class, 'index'])->name('site.pubFormAv');
Route::post('formConteudo', [FormConteudoController::class, 'form'])->name('site.pubFormAv.form');

Route::get('respForm', [RespFormController::class, 'index'])->name('site.respForm');

Route::get('cadModerador', [CadModeradorController::class, 'index'])->name('site.cadModerador');
Route::post('cadModerador', [CadModeradorController::class, 'form'])->name('site.cadModerador.form');
*/


Route::middleware(['auth'])->group(function () { 

    Route::get('eixosPerguntas/{slug}', [EixosController::class, 'show'])
         ->name('eixo.show')->middleware('type:aluno');

    Route::get('listaRespostasAlunos/{question}', [EixosController::class, 'showQuestion'])
         ->name('question.show')->middleware('type:aluno');

    Route::get('addPergunta', [AddPerguntaController::class, 'create'])
         ->name('question.create')->middleware('type:aluno');
    Route::post('addPergunta', [AddPerguntaController::class, 'store'])
         ->name('question.store')->middleware('type:aluno');
    
    Route::get('listaRespostasAlunos/{question}/responder', [AddRespostaController::class, 'index'])
         ->name('reply.create')->middleware('type:aluno');
    Route::post('listaRespostasAlunos/{question}/responder', [AddRespostaController::class, 'store'])
         ->name('reply.store')->middleware('type:aluno');

     Route::get('responderFormulario', [ResponderFormularioController::class, 'index'])->name('site.responderFormulario')->middleware('type:aluno');

     Route::get('/suspPergunta', [SuspPerguntaController::class, 'index'])->name('site.suspPergunta')
     ->middleware('type:admin'); 

     Route::get('resultForm', ResultFormController::class)->name('site.resultForm')->middleware('type:admin');
     Route::get('eixosPerguntasAdmin', [EixosControllerAdmin::class, 'index'])->name('site.eixosPerguntasAdmin')->middleware('type:admin');

     Route::post('suspPergunta', [SuspPerguntaController::class, 'form'])->name('site.SuspPergunta.form')->middleware('type:admin');

     Route::get('suspUsuario', [SuspUsuarioController::class, 'index'])->name('site.SuspUsuario')->middleware('type:admin');
     Route::post('suspUsuario', [SuspUsuarioController::class, 'form'])->name('site.SuspUsuario.form')->middleware('type:admin');

     Route::get('formConteudo', [FormConteudoController::class, 'index'])->name('site.pubFormAv')->middleware('type:admin');
     Route::post('formConteudo', [FormConteudoController::class, 'form'])->name('site.pubFormAv.form')->middleware('type:admin');

     Route::get('respForm', [RespFormController::class, 'index'])->name('site.respForm')->middleware('type:admin');

     Route::get('cadModerador', [CadModeradorController::class, 'index'])->name('site.cadModerador')->middleware('type:admin');
     Route::post('cadModerador', [CadModeradorController::class, 'form'])->name('site.cadModerador.form')->middleware('type:admin');
     
     Route::get('verifSubmissoes', [VerifSubmissaoController::class, 'index'])->name('site.verifSubmissoes')->middleware('type:moderador');

     Route::get('relatorios', [RelatoriosController::class, 'index'])->name('site.relatorios')->middleware('type:moderador');

     Route::get('listaPerguntas', [ListaPerguntasController::class, 'index'])->name('site.listaPerguntas')->middleware('type:moderador');
     Route::get('listaRespostas', [ListaRespostasController::class, 'index'])->name('site.listaRespostas')->middleware('type:moderador');
});


//Index
Route::get('/', HomeController::class)->name('site.index'); 


Route::get('subCadastro', [SubCadastroController::class, 'index'])->name('site.subCadastro');

Route::post('/logout', function (Logout $logout) {
    $logout();
    return redirect('/'); 
})->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
