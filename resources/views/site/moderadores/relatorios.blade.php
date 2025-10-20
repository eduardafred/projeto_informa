@extends('site.layouts.moderador')

@section('content')

<style>
        
        .opcoes {
            background-color: #FFFFFF;
            border-radius: 1rem;
            padding: 3rem;
            margin-top: 7rem;
        }
        
        .user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #6B7A8F;
            color: #FFFFFF;
            padding: 0.75rem 0.75rem 0.75rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }
        .user-item:last-child { margin-bottom: 0; }
        .user-item .btn-options {
            width: 40px; height: 40px;
            border-radius: 50%;
            background-color: #FFFFFF;
            color: #1f2a40;
            border: none;
            display: grid;
            place-items: center;
        }
    </style>


    <main class="container mt-3">
        <div class="opcoes">
                <div class="user-item">
                    <span>Conteúdos denunciados</span>
                    <button class="btn btn-options">
                        <i class="bi bi-file-earmark-arrow-down"></i>
                    </button>
                </div>
                <div class="user-item">
                    <span>Submissões de Cadastro</span>
                    <button class="btn btn-options">
                        <i class="bi bi-file-earmark-arrow-down"></i>
                    </button>
                </div>
        </div>
    </main>

@endsection
