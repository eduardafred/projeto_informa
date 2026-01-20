@extends('site.layouts.aluno')

@section('content')

<style>        
        main.container {
            max-width: 900px;
        }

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

        .questions-container {
            margin-top: 5vh;
            background-color: #d8e6f3;
            border: 2px solid #1f2a40;
            border-radius: 25px;
            padding: 1rem 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .list-group-item {
            background-color: transparent;
            border: none;
            padding: 1rem 2rem;
            border-bottom: 2px solid #1f2a40; 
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
    <main class="container mt-3">

    <header class="header-perguntas">
        <div class="container">
            <div class="row align-items-center">
                <form method="GET" action="{{ route('eixo.show', $eixo->slug) }}">
                    <input  wire:model.live.debounce.200ms="searchTerm" type="text" name="search" value="{{ $searchTerm ?? '' }}" class="form-control search-input" placeholder="pesquisa de perguntas">
                </form>
            </div>
        </div>

        <div class="questions-container">
            <ul class="list-group list-group-flush">
                @forelse($questions as $question)
                <li class="list-group-item d-flex justify-content-between align-items-center">

                <div class="flex-grow-1 text-break me-3">
                    <span class="question-text">{{ $question->content }}</span>
                </div>

                <div class="flex-shrink-0">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('question.show', $question->_id) }}" class="btn responses">Ver respostas</a>
                        <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-three-dots-vertical"></i></button>
                    </div>  
                </div>

                    <!--MODAL DE DENÚNCIA DE CONTEÚDO-->
                        <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="modalLabel">Denunciar conteúdo inadequado?</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Autor: {{ $question->user->name }}
                                        <p>As denúncias de conteúdo inadequado são analisadas pela administração e podem acarretar na suspensão do usuário ou do conteúdo.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-confirm" data-bs-dismiss="modal">Denunciar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                </li>
                @empty
                    @if($search)
                        <p>Nenhuma pergunta para o termo " <strong>{{ $search }}</strong> "</p>
                    @else
                        <p>Ainda não há perguntas para o eixo " <strong>{{ $eixo->name }}</strong> "</p>
                    @endif
                @endforelse
            </ul>
        </div>
        
    </main>


@endsection
