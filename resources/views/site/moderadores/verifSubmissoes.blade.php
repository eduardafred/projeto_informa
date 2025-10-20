@extends('site.layouts.moderador')

@section('content')

<style>
        .container{
            margin-top: 5vh;
        }

        /* Estilos do Container de Perguntas */
        .questions-container {
            margin-top: 10vh;
            background-color: #e0e4ebff;
            border-radius: 25px; /* Bordas bem arredondadas */
            padding: 0 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .questions-container .list-group {
            display: flex;
            flex-direction: column;
            gap: 1rem; /* Espaço de 1rem APENAS ENTRE os itens */
            padding: 1.5rem 0; /* Espaçamento interno para o conjunto de itens */
        }

        /* Estilos para cada item da lista de perguntas */
        .list-group-item {
            background-color: #ffffffa1;
            border-radius: 25px;
            padding: 1.5rem;
            font-weight: 500;
            font-size: 1.1rem;
            border: none;
        }

        /* Estilos dos botões */
        .btn-responses {
            background-color: #1f2a40;
            color: white;
            border: none;
            border-radius: 50px; /* Botão em formato de pílula */
            font-weight: 700;
            font-size: 1rem;
            padding: 0.5rem 1.25rem;
        }
        
        .btn-responses:hover {
            background-color: #6a819e; /* Tom mais escuro ao passar o mouse */
            color: #d8e6f3;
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


    <main class="container mt-3">
        <div class="questions-container">
            <ul class="list-group">
                
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">Submissão 1</span>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-responses"><i class="bi bi-file-earmark"></i></button>
                        <button class="btn btn-responses" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-person-check-fill"></i></i></button>
                    </div>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">Submissão 2</span>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-responses"><i class="bi bi-file-earmark"></i></button>
                        <button class="btn btn-responses" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-person-check-fill"></i></i></button>
                    </div>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">Submissão 3</span>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-responses"><i class="bi bi-file-earmark"></i></button>
                        <button class="btn btn-responses" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-person-check-fill"></i></i></button>
                    </div>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">Submissão 4</span>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-responses"><i class="bi bi-file-earmark"></i></button>
                        <button class="btn btn-responses" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-person-check-fill"></i></i></button>
                    </div>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="question-text">Submissão 5</span>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-responses"><i class="bi bi-file-earmark"></i></button>
                        <button class="btn btn-responses" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções"><i class="bi bi-person-check-fill"></i></i></button>
                    </div>
                </li>

            </ul>
        </div>
    </main>

     <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                    <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalLabel">Aprovar Submissão de Cadastro?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-confirm" data-bs-dismiss="modal">Aprovar</button>
            </div>
            </div>
        </div>
    </div>

@endsection
