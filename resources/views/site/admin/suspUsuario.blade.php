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
            background-color: #6B7A8F;
            border: none;
            border-radius: 50px;
            height: 50px;
            color: #FFFFFF;
            padding-left: 1.5rem;
            font-size: 1rem;
        }
        .search-bar .form-control::placeholder { color: rgba(255, 255, 255, 0.7); }
        .search-bar .btn-search {
            width: 50px; height: 50px;
            flex-shrink: 0;
            border-radius: 50%;
            background-color: #6B7A8F;
            color: #FFFFFF;
            border: none;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
        }

        /* Lista de usuários */
        .users-list {
            background-color: #FFFFFF;
            border-radius: 1rem;
            padding: 1.5rem;
        }
        .user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #6B7A8F;
            color: #FFFFFF;
            padding: 0.75rem 0.75rem 0.75rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .user-item:last-child { margin-bottom: 0; }
        .user-item .btn-options {
            width: 40px; height: 40px;
            border-radius: 50%;
            background-color: #FFFFFF;
            color: #6B7A8F;
            border: none;
            display: grid;
            place-items: center;
        }

        /* --- NOVOS ESTILOS PARA A MODAL DE SUSPENSÃO DE USUÁRIO --- */
        #suspendUserModal .modal-content {
            background-color: #3B465A;
            color: #FFFFFF;
            border-radius: 1rem;
            border: none;
        }
        #suspendUserModal .modal-header, #suspendUserModal .modal-footer { border: none; }
        #suspendUserModal .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
        
        /* Container para as opções de tempo */
        .suspension-options {
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 1rem 0;
            margin-left: -2rem;
        }
        /* Esconde o radio button padrão */
        .suspension-options .form-check-input { display: none; }

        /* Estiliza a label para parecer um botão clicável */
        .suspension-options .form-check-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            font-size: 0.9rem;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        .suspension-options .form-check-label:hover { opacity: 1; }

        /* Cria o círculo customizado */
        .suspension-options .form-check-label::before {
            content: '';
            display: block;
            width: 22px;
            height: 22px;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            margin-bottom: 0.5rem;
            background-color: transparent;
            transition: all 0.2s;
        }

        /* Estilo do círculo quando a opção está selecionada */
        .suspension-options .form-check-input:checked + .form-check-label::before {
            background-color: #FFFFFF;
            /* Efeito de anel interno */
            box-shadow: inset 0 0 0 4px #3B465A;
        }
        .suspension-options .form-check-input:checked + .form-check-label {
            opacity: 1;
            font-weight: bold;  
        }
        
        #suspendUserModal .modal-footer {
            border: none;
            justify-content: center;
            padding-bottom: 1.5rem;
        }
        #suspendUserModal .btn-confirm {
            background-color: #6B7A8F;
            color: #FFFFFF;
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 2rem;
        }
    </style>

    <div class="page-container">
        <div class="panel">
            <div class="search-bar">
                <input type="text" class="form-control" placeholder="pesquisar usuários">
                <button class="btn btn-search" aria-label="Pesquisar"><i class="bi bi-search"></i></button>
            </div>

            <div class="users-list">
                <div class="user-item">
                    <span>usuário 1</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendUserModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
                <div class="user-item">
                    <span>usuário 2</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendUserModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
                <div class="user-item">
                    <span>usuário 3</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendUserModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
                <div class="user-item">
                    <span>usuário 4</span>
                    <button class="btn btn-options" data-bs-toggle="modal" data-bs-target="#suspendUserModal" aria-label="Opções">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="suspendUserModal" tabindex="-1" aria-labelledby="suspendUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="suspendUserModalLabel">Suspender Usuário</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <div class="suspension-options">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="suspensionTime" id="time1" value="7d" checked>
                            <label class="form-check-label" for="time1">1 semana</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="suspensionTime" id="time2" value="15d">
                            <label class="form-check-label" for="time2">15 dias</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="suspensionTime" id="time3" value="1m">
                            <label class="form-check-label" for="time3">1 mês</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-confirm" data-bs-dismiss="modal">Confirmar</button>
                </div>
            </div>
        </div>
    </div>
@endsection