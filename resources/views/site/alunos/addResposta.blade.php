@extends('site.layouts.aluno')

@section('content')
    <style>
        /* Container principal para centralizar o conteúdo */
        .main-content {
            display: flex;
            justify-content: center; /* Centraliza horizontalmente */
            align-items: center;    /* Centraliza verticalmente */
            /* Ajusta a altura para preencher o espaço abaixo da sua navbar */
            /* Você pode ajustar o valor de 80vh se sua navbar for maior ou menor */
            height: 80vh; 
        }

        /* Container do formulário (a pílula cinza) */
        .theme-adder-container {
            background-color: #788a9c; /* Cor de fundo cinza-azulado */
            border-radius: 60px;       /* Bordas bem arredondadas para formar a pílula */
            padding: 70px;             /* Espaçamento interno */
            display: vertical;             /* Usa flexbox para alinhar os itens internos */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Sombra suave opcional */
        }

        /* O campo de texto */
        .theme-input {
            width: 100%;           /* Largura do campo de texto */   
            padding: 50px;          /* Espaçamento interno */
            outline: none;          /* Remove a borda azul ao focar */
            word-break: break-word; /* Permite quebra de palavras em qualquer ponto */
            border: none;           /* Remove a borda padrão */
            border-radius: 10px;    /* Bordas levemente arredondadas */
            font-size: 25px;        /* Tamanho da fonte */ 
        }

        /* O botão de adicionar */
        .add-button {
            width: 20%;           /* Largura do campo de texto */   
            margin-left: 80%;
            background-color: #1f2a40;  /* Cor de fundo azul escuro */
            color: white;               /* Cor do ícone '+' */
            height: 80px;               /* Altura do botão */
            margin-top: 10px;
            border-radius: 10px;        /* Bordas bem arredondadas */
            border: none;               /* Remove a borda padrão */
            font-size: 50px;            /* Tamanho do ícone '+' */
            cursor: pointer;            /* Muda o cursor para indicar que é clicável */
            display: flex;
            justify-content: center;
            align-items: center;  
        }

        /* Efeito visual ao passar o mouse sobre o botão */
        .add-button:hover {
            background-color: #2a3a57; /* Um tom um pouco mais claro */
        }

        .pergunta { 
            background-color: white;
            color: #6B7A8F;
            padding: 1.5rem;
            border-radius: 50px;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Sombra suave opcional */
        }

    </style>
    
    <main class="main-content">

        <div class="container">
                <div class="pergunta">
                    <a>
                        <i class="fas fa-eraser"></i> Pergunta
                    </a>
                </div>

            <form action="#" method="POST">
                <div class="theme-adder-container">
                    <textarea class="theme-input" placeholder="Resposta"></textarea>
                    <div><button type="submit" class="add-button">+</button> </div>
                         
                    
                </div>
                
            </form>

        </div>

    </main>
@endsection