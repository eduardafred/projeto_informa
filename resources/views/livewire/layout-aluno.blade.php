<div>
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            height: 100vh; 
        }
        
        main {
            flex-grow: 1;
        }

        .sidebar {
            background-color: #1f2a40;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            z-index: 1030;
            transition: all 0.3s;
            outline: none; 
        }

        .content-with-sidebar {
            margin-left: 280px;
        }

        .btn{
            color: #d8e6f3;
        }

        .btn:hover{
            background-color: #d8e6f3;
            color:  #1f2a40;
        }

        .btn-logout {
            color: #1f2a40;
            border: none;
            font-size: 1rem;
            background-color: transparent;
            width: 100%;
        }

        .nav-link{
           color: #d8e6f3;
        }

        .nav-link:hover{
            background-color: #d8e6f3;
            color:  #1f2a40;
        }

    </style>
    <body class="bg-light">

        <div class="sidebar d-flex flex-column flex-shrink-0 p-3">
                
            <div class="text-center mb-4 dropdown">
                    <button class="btn" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle" style="font-size: 3rem;"></i>                
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item">
                            <button wire:click="logout" class="btn-logout" type="button">
                                Sair
                            </button>
                            </a>
                        </li>
                        <li><a href="{{ route('profile') }}">
                            <button type="submit" class="btn-logout">
                                    Meu Perfil
                            </button></a>
                        </li>
                    </ul>
                </div>

            <ul class="nav nav-pills flex-column mb-auto">

                @foreach($eixos as $eixo)
                    <li class="nav-item mb-2">
                        <a href="{{ route('eixo.show', $eixo->slug) }}" class="nav-link p-3" style="font-size: 1rem;" aria-current="page">
                            {{ $eixo->name }}
                        </a>
                    </li>
                @endforeach
                <li class="nav-item mb-2">
                    <a href="{{ route('question.create') }}" class="nav-link p-3" style="font-size: 1rem;">
                        Perguntar
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('site.responderFormulario') }}" class="nav-link p-3" style="font-size: 1rem;">
                        Responder Formulário
                    </a>
                </li>
            </ul>
        </div>
        
        <footer class="footer mt-auto py-5 text-black">
            <div class="container text-center">
                <span>&copy; 2025 Todos os direitos reservados.</span>
            </div>
        </footer>
    </body>
</div>
