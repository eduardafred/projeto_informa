<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Fórum Informá - Admin </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
       
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex-grow: 1;
        }

        .bg-custom-main {
            background-color: #1f2a40;
        }

        .navbar .btn {
            color: #FFFFFF;
        }

        .navbar .btn:hover {
            background-color: #5a687d; 
        }

        .btn-logout {
            color: #1f2a40;
            border: none;
            font-size: 1rem;
            background-color: transparent;
            width: 100%;
        }
    </style>
    @livewireStyles
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-custom-main shadow-sm">
        <div class="container"> 
            <div class="dropdown">
                <button class="btn" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-1"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li><form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-logout">
                                Sair
                            </button>
                        </form>
                    </li>
                    <li><a href="{{ route('profile') }}">
                        <button type="submit" class="btn-logout">
                                Meu Perfil
                        </button></a>
                    </li>
                </ul>
            </div>

            <div class="d-flex align-items-center ms-auto">
                 <button class="btn ms-5" type="button" data-bs-toggle="modal" data-bs-target="#servicosModal">
                    <i class="bi bi-three-dots-vertical fs-1"></i>
                </button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        @yield('content')
    </main>

    <footer class="footer mt-auto py-5 bg-custom-main text-white">
        <div class="container text-center">
            <span>&copy; 2025 Todos os direitos reservados.</span>
        </div>
    </footer>

    <div class="modal fade" id="servicosModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Funcionalidades</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('site.SuspUsuario') }}" class="list-group-item list-group-item-action">Gerenciar Usuários</a>
                        <a href="{{ route('site.suspPergunta') }}" class="list-group-item list-group-item-action">Suspensão de Perguntas</a>
                        <a href="{{ route('site.pubFormAv') }}" class="list-group-item list-group-item-action">Publicação de Pesquisa</a>
                        <a href="{{ route('site.resultForm') }}" class="list-group-item list-group-item-action">Resultados Pesquisa de Conteúdo</a>
                        <a href="{{ route('site.cadModerador') }}" class="list-group-item list-group-item-action">Cadastrar Moderador</a>
                        <a href="{{ route('site.eixosPerguntasAdmin') }}" class="list-group-item list-group-item-action">Eixos temáticos</a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @livewireScripts
</body>
</html>