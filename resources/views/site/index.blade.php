<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo ao Fórum Informá</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>

        body, html {
            height: 100%;
            overflow-x: hidden; 
        }

        .painel-esquerdo {
            background-color: #E0E4EB;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3rem;
        }

        .title h1 {
            font-size: 13rem;
            font-weight: 700;
            color: #3B465A;
            line-height: 1.2;
            margin: 0;
            opacity: 0.8;
        }

        .painel-direito {
            background-color: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3rem;
        }

        .opcoes-login {
            width: 100%;
            max-width: 400px; 
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* Estilo de cada painel (Admin e Aluno) */
        .painel-selecao {
            background-color: #7D93B0;
            color: #FFFFFF;
            border-radius: 20px;
            padding: 2rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .painel-selecao:hover {
            transform: scale(1.04);
            background-color: #3B465A;
        }
        .painel-selecao i { /* Usando a tag <i> para os ícones do Bootstrap Icons */
            font-size: 2.5rem;
        }
        .painel-selecao .painel-texto h5 {
            margin: 0;
            font-weight: 700;
        }

        /* Estilos para o Modal (sem alterações) */
        #modal-alunos .modal-content {
            background-color: #FFFFFF;
            border-radius: 25px;
            border: none;
        }
        .btn {
            display: block;
            width: 100%;
            text-decoration: none;
            text-align: center;
            padding: 1rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .btn.login {
            background-color: #7D93B0;
            color: #FFFFFF;
        }
        .btn.cadastro {
            background-color: transparent;
            color: #7D93B0;
            border: 2px solid #7D93B0;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row min-vh-100 g-0">
            
            <div class="col-lg-7 painel-esquerdo">
                <div class="title">
                    <h1>Fórum</h1>
                    <h1>Informá</h1>
                </div>
            </div>

            <div class="col-lg-5 painel-direito">
                <div class="opcoes-login">
                    <a href="{{ route('site.loginAdmin') }}" class="painel-selecao">
                        <i class="bi bi-shield-shaded"></i> 
                        <div class="painel-texto">
                            <h5>Administrador</h5>
                        </div>
                    </a>
                    
                    <a href="#" class="painel-selecao" data-bs-toggle="modal" data-bs-target="#modal-alunos">
                        <i class="bi bi-people-fill"></i>   
                        <div class="painel-texto">
                            <h5>Aluno</h5>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="modal-alunos" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> 
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <a href="{{ route('site.loginAlunos') }}" class="btn login mb-3">Login</a>
                    <a href="{{ route('site.subCadastro') }}" class="btn cadastro">Cadastre-se</a>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>