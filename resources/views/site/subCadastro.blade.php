<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Fórum Informá - Alunos </title>

    

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {
            background-color: #d8e6f3;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        .card-container {
            margin-top: 5%;
            display: flex;
            justify-content: center;
            width: 100%;
            max-width: 900px;
            background-color: #FFFFFF;
            border-radius: 30px;
            overflow: hidden; /* Garante que o conteúdo interno respeite as bordas arredondadas */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Painel esquerdo (Formulário) */
        .info-section {
            flex-basis: 50%; /* Ocupa 50% da largura */
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .info-section h2 {
            font-size: 4rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            color: #1f2a40d6;
        }

        /* Painel direito (Título e botão de enviar) */
        .form-section {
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

        /* Estilos dos campos de input */
        .input-field {
            width: 100%;
            background-color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1rem;
            color: #1f2a40d6;
            outline: none; /* Remove a borda azul ao focar */
        }

        .input-field::placeholder {
            color: #1f2a40d6;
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
            margin-top: 2rem;
        }

        .submit-btn:hover{
            background-color: #1f2a40;
            color: #FFFFFF;
        }

        .input-file {
            display: none; 
        }
        .input-label {
            background-color: #d8e6f3;
            color: #1f2a40;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

    </style>
</head>
<body>
    <main class="card-container">

        <section class="info-section">
            <h2>Fórum Informá
        </section>

        <section class="form-section">
            <form action="#" method="POST">
                <input type="text" class="input-field" placeholder="nome" required>
                <input type="email" class="input-field" placeholder="email" required>
                <input type="password" class="input-field" placeholder="senha" required>
                <input type="text" class="input-field" placeholder="matrícula" required>
                <form action="/upload" method="POST" enctype="multipart/form-data">
                    <input type="file" accept=".pdf" id="meu-arquivo" class="input-file">

                    <label for="meu-arquivo" class="input-label">
                        <i class="bi bi-upload"></i> Escolher Arquivo
                    </label>
                </form>

                <button type="submit" class="submit-btn">Enviar</button>
            </form>
    </main>
   
    <footer class="footer mt-auto py-5 text-black">
        <div class="container text-center">
            <span>&copy; 2025 Todos os direitos reservados.</span>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>