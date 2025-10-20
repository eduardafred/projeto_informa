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
            background-color: transparent;
            border-radius: 30px;
            overflow: hidden; /
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .info-section {
            flex-basis: 50%; 
            padding: 4rem;
            display: flex;
            flex-direction: column;
            background-color: #1f2a40d6;
            justify-content: center;
            z-index: 1;
        }
        
        .info-section h2 {
            font-size: 4rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            color: #FFFFFF;
        }

        .form-section {
            flex-basis: 55%;
            margin-left: -50px;
            z-index: 2;
            background-color: #FFFFFF;
            color: #1f2a40d6;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            border-top-right-radius: 30px;
            border-bottom-right-radius: 30px;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .input-field, .form-check {
            width: 100%;
            background-color: #1f2a40d6;
            border: none;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1rem;
            color: #FFFFFF;
            outline: none; 
        }

        .input-field::placeholder {
            color: #FFFFFF;
            font-weight: 400;
        }

        .form-check{
            display: flex;
            justify-content: center;
            gap: 5rem;
            padding: 2rem 0; 
        }

        .form-check-input { 
            display: none;
        }

        .form-check-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .form-check-label::before {
            content: '';
            display: block;
            width: 22px;
            height: 22px;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            margin-bottom: 0.5rem;
            background-color: transparent;
        }

        .form-check-input:checked + .form-check-label::before {
            background-color: #FFFFFF;
            box-shadow: inset 0 0 0 3px #3B465A;
        }
        
        .submit-btn {
            background-color: #1f2a40d6;
            color: #FFFFFF;
            border: none;
            border-radius: 50px;
            padding: 1rem 3rem;
            font-size: 1.2rem;
            cursor: pointer;
            margin-top: 2rem;
        }

        .submit-btn:hover{
            background-color: #d8e6f3;
            color: #1f2a40d6;
        }

        .input-file {
            display: none; 
        }
        .input-label {
            background-color: #1f2a40;
            color: #d8e6f3;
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
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipoLogin" id="aluno" value="aluno" checked>
                    <label class="form-check-label" for="aluno">Aluno</label>
                    <input class="form-check-input" type="radio" name="tipoLogin" id="moderador" value="moderador">
                    <label class="form-check-label" for="moderador">Moderador</label>
                </div>
                <input type="text" class="input-field" placeholder="matrícula" required>
                <input type="email" class="input-field" placeholder="email" required>
                <input type="password" class="input-field" placeholder="senha" required>                
                <button type="submit" class="submit-btn">Login</button>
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