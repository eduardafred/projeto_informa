@extends('site.layouts.admin')

@section('content')
    <style>

        .card-container {
            margin-top: 4%;
            margin-bottom: 4%;
            margin-left: 15%;
            margin-right: 15%;
            display: flex;
            width: 100%;
            max-width: 900px;
            background-color: #FFFFFF;
            border-radius: 30px;
            overflow: hidden; /* Garante que o conteúdo interno respeite as bordas arredondadas */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Painel esquerdo (Formulário) */
        .form-section {
            flex-basis: 50%; /* Ocupa 50% da largura */
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        /* Painel direito (Título e botão de enviar) */
        .info-section {
            flex-basis: 50%;
            background-color: #1f2a40d6;
            color: #FFFFFF;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            border-top-right-radius: 30px;
            border-bottom-right-radius: 30px;
        }
        
        .info-section h2 {
            font-size: 2.5rem;
            line-height: 1.2;
            margin-bottom: 4rem;
        }

        /* Estilos dos campos de input */
        .input-field {
            width: 100%;
            background-color: #1f2a40d6;
            border: none;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1rem;
            color: #FFFFFF;
            outline: none; /* Remove a borda azul ao focar */
        }

        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 400;
        }
        
        /* Estilo do botão de envio */
        .submit-btn {
            background-color: #FFFFFF;
            color: #1f2a40;
            border: none;
            border-radius: 50px;
            padding: 1rem 3rem;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .submit-btn:hover{
            background-color: #cdcad8ff;
            color: #1f2a40; 
            font-weight: 500;
        }

    </style>
       
    <main class="card-container">

        <section class="form-section">
            <form action="#" method="POST">
                <input type="text" class="input-field" placeholder="nome" required>
                <input type="email" class="input-field" placeholder="email" required>
                <input type="password" class="input-field" placeholder="senha" required>
                <input type="text" class="input-field" placeholder="matrícula" required>
                <input type="text" class="input-field" placeholder="turma/curso" required>
            </form>
        </section>

        <section class="info-section">
            <h2>Cadastro de Moderadores</h2>
            <button type="submit" class="submit-btn">Enviar</button>
        </section>

    </main>
   
@endsection