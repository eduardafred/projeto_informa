@extends('site.layouts.aluno')

@section('content')

<style>        
        .header-perguntas {
            padding: 1.5rem 0;
        }

        .container{
            margin-top: 5vh;
        }
        
        .search-input {
            background-color: #1f2a40;
            border: none;
            border-radius: 50px; 
            padding: 0.75rem 1.5rem;
            color: white;
            width: 100%;
            font-weight: 600;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 600;
        }
        
        .search-input:focus {
            background-color: #d8e6f3;
            color: #1f2a40;
            box-shadow: 0 0 0 0.25rem rgba(125, 147, 176, 0.5);
        }

        .profile-icon {
            color: white;
            height: 50px;
            width: 50px;
            background-color: #1f2a40;
            border-radius: 50%;
            cursor: pointer;
        }

        .profile-icon:focus {
            background-color: #d8e6f3;
            color: #1f2a40;
            box-shadow: 0 0 0 0.25rem rgba(125, 147, 176, 0.5); 
        }

        .questions-container {
            margin-top: 10vh;
            background-color: #d8e6f3;
            border: 2px solid #1f2a40;
            border-radius: 25px;
            padding: 1rem 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .list-group-item {
            background-color: transparent;
            border: none;
            border-bottom: 2px solid #1f2a40; 
            padding: 1.5rem 0;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .question-text {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .btn.responses {
            background-color: #1f2a40;
            color: white;
            border: none;
            border-radius: 50px; 
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0.5rem 1.25rem;
        }
        
        .btn.responses:hover {
            background-color: #6a819e; 
            color: #d8e6f3;
        }
        
        .btn-options {
            color: #1f2a40;
            background-color: transparent;
            border: none;
            font-size: 1.5rem;
            padding: 0 0.5rem;
        }
        
        .btn-options:hover, .btn-options:focus {
            color: #586b85;
            box-shadow: none; 
        }

        #modal .modal-content {
            background-color: #FFFFFF;
            color: #3B465A;
            border: none;
        }
           
        #modal .btn-confirm {
            background-color: #1f2a40;
            color: #FFFFFF;
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 2rem;
        }

    </style>

    @if(session('message'))
    <div style="color: green; margin-bottom: 15px;">
        {{ session('message') }}
    </div>
    @endif

    <header class="header-perguntas">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-10 col-md-11">
                    <input type="text" class="form-control search-input" placeholder="pesquisa de perguntas">
                </div>
                <div class="col-2 col-md-1 d-flex justify-content-end">
                    <button class="profile-icon "><i class="bi bi-search"></i></button>
                </div>
            </div>
        </div>

    <main class="container mt-3">
        <div class="questions-container">
            <ul class="list-group list-group-flush">
                
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">pergunta 1</span>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('site.listaRespostasAlunos') }}" class="btn responses">Ver respostas</a>
                        <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-three-dots-vertical"></i></button>
                    </div>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">pergunta 2</span>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('site.listaRespostasAlunos') }}" class="btn responses">Ver respostas</a>
                        <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-three-dots-vertical"></i></button>
                    </div>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">pergunta 3</span>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('site.listaRespostasAlunos') }}" class="btn responses">Ver respostas</a>
                        <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-three-dots-vertical"></i></button>
                    </div>
                </li>
                
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">pergunta 4</span>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('site.listaRespostasAlunos') }}" class="btn responses">Ver respostas</a>
                        <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-three-dots-vertical"></i></button>
                    </div>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">pergunta 5</span>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('site.listaRespostasAlunos') }}" class="btn responses">Ver respostas</a>
                        <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-three-dots-vertical"></i></button>
                    </div>
                </li>

            </ul>
        </div>
    </main>

     <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                    <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalLabel">Denunciar conteúdo inadequado?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p>As denúncias de conteúdo inadequado são analisadas pela administração e podem acarretar na suspensão do usuário ou do conteúdo.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-confirm" data-bs-dismiss="modal">Denunciar</button>
            </div>
            </div>
        </div>
    </div>


@endsection
