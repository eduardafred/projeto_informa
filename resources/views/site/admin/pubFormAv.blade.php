@extends('site.layouts.admin')

@section('content')
    <style>
        .form-creation-page {
            padding: 2rem 1rem;
            max-width: 900px;
            margin: auto;
        }

        /* Cabeçalho superior com o nome do formulário e botão */
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #FFFFFF;
            border-radius: 50px;
            padding: 0.75rem 1rem 0.75rem 0; /* Ajustado para o input */
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            margin-bottom: 2rem;
        }

        /* MODIFICADO: Estilo para o campo de input do título */
        .form-header  .form-input {
            flex-grow: 1; /* Faz o input ocupar o espaço disponível */
            border: none;
            background-color: transparent;
            font-size: 1.1rem;
            color: #333;
            padding: 0.75rem 2rem;
        }
        /* Remove a borda azul do bootstrap ao focar */
        .form-header .form-input:focus {
            outline: none;
            box-shadow: none;
        }

        .form-header .btn-publish {
            background-color: #6B7A8F;
            color: #FFFFFF;
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            transition: background-color 0.2s;
            flex-shrink: 0; /* Impede que o botão encolha */
        }
        .form-header .btn-publish:hover {
            background-color: #8494a8;
        }

        /* Container cinza que agrupa as perguntas */
        .questions-container {
            background-color: #6B7A8F;
            border-radius: 2rem;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        /* MODIFICADO: Estilo para os campos de textarea das perguntas */
        .questions-container .question-input {
            background-color: #FFFFFF;
            color: #495057;
            border-radius: 30px !important; /* Força o arredondamento */
            padding: 1.25rem 2rem;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            border: none;
            resize: vertical; /* Permite redimensionar apenas na vertical */
            min-height: 80px; /* Altura inicial */
        }
        .questions-container .question-input:focus {
            outline: none;
            box-shadow: none;
            border: none;
        }

        .questions-container .question-input:last-child {
            margin-bottom: 0;
        }
    </style>

    <div class="form-creation-page">
        <form action="#" method="POST">
            @csrf

            <div class="form-header">
                <input type="text" class="form-control form-input" name="form_title" placeholder="Nome do formulário" required>
                <input type="date" class="form-control form-input" name="form_date"  required> 
                <button type="submit" class="btn btn-publish">publicar</button>
            </div>

            <div class="questions-container">
                <textarea class="form-control question-input" name="questions[]" placeholder="Digite a pergunta 1"></textarea>
                
            </div>
        </form>
    </div>
@endsection