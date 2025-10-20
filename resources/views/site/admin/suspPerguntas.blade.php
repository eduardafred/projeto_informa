@extends('site.layouts.admin')

@section('content')
    <style>
        /* Container que envolve a página para centralizar o conteúdo sem afetar o body */
        .page-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem; /* Adiciona um respiro nas laterais e no topo/fundo */
            /* Ajuste o valor de 80vh para ocupar a altura desejada abaixo da sua navbar */
            min-height: 75vh; 
        }

        /* Painel principal que contém tudo */
        .panel {
            width: 100%;
            max-width: 1000px;
            background-color: #f8f9fa; /* Branco suave (fundo do painel) */
            border-radius: 2rem; /* Bordas bem arredondadas */
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        /* Barra de pesquisa personalizada */
        .search-bar {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .search-bar .form-control {
            flex-grow: 1;
            background-color: #6B7A8F; /* Cor principal */
            border: none;
            border-radius: 50px; /* Formato de pílula */
            height: 50px;
            color: #FFFFFF; /* Cor do texto */
            padding-left: 1.5rem;
            font-size: 1rem;
        }
        .search-bar .form-control::placeholder { 
            color: rgba(255, 255, 255, 0.7); 
        }
        .search-bar .btn-search {
            width: 50px; height: 50px;
            flex-shrink: 0;
            border-radius: 50%; /* Botão circular */
            background-color: #6B7A8F; /* Cor principal */
            color: #FFFFFF; /* Cor do texto */
            border: none;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
        }

        /* Lista de perguntas */
        .questions-list {
            background-color: #FFFFFF; /* Cor do texto */
            border-radius: 1rem;
            padding: 1.5rem;
        }
        .question-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #6B7A8F; /* Cor principal */
            color: #FFFFFF; /* Cor do texto */
            padding: 0.75rem 0.75rem 0.75rem 1.5rem;
            border-radius: 50px; /* Formato de pílula */
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .question-item:last-child { 
            margin-bottom: 0; 
        }
        .question-item .btn-options {
            width: 40px; 
            height: 40px;
            border-radius: 50%;
            background-color: #FFFFFF; /* Cor do texto */
            color: #6B7A8F; /* Cor principal */
            border: none;
            display: grid;
            place-items: center;
        }

        /* --- ESTILOS PARA A MODAL DE SUSPENSÃO --- */
        #suspendModal .modal-content {
            background-color: #3B465A; /* Cor de destaque */
            color: #FFFFFF; /* Cor do texto */
            border-radius: 1rem;
            border: none;
        }
        #suspendModal .modal-header, #suspendModal .modal-footer { 
            border: none; 
        }
        #suspendModal .denuncias-count {
            color: rgba(255, 255, 255, 0.8);
            margin-top: 0.5rem;
            margin-bottom: 1.5rem;
        }
        #suspendModal .btn-confirm {
            background-color: #6B7A8F; /* Cor principal */
            color: #FFFFFF; /* Cor do texto */
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            transition: background-color 0.2s;
        }
        #suspendModal .btn-confirm:hover { 
            background-color: #8494a8; 
        }
        #suspendModal .btn-close { 
            filter: invert(1) grayscale(100%) brightness(200%); 
        }
    </style>

    <div class="page-container">
        <div class="panel">
            <div class="search-bar">
                <input type="text" class="form-control" placeholder="pesquisar pergunta">
                <button class="btn btn-search" aria-label="Pesquisar"><i class="bi bi-search"></i></button>
            </div>

            <div class="questions-list">
                <div class="question-item">
                    <span>pergunta 1</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
                <div class="question-item">
                    <span>pergunta 2</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
                <div class="question-item">
                    <span>pergunta 3</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
                <div class="question-item">
                    <span>pergunta 4</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="suspendModal" tabindex="-1" aria-labelledby="suspendModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="suspendModalLabel">Suspender Conteúdo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body text-center">
                    <p class="denuncias-count">Quantidade de denúncias: <strong>
                    </strong></p>
                    <button type="button" class="btn btn-confirm" data-bs-dismiss="modal">confirmar</button>
                </div>
            </div>
        </div>
    </div>
@endsection