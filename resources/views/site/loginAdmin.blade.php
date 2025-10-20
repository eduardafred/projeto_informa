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
            justify-content: center;
            margin-top: 5%;
            display: flex;
            max-width: 100%;
            max-height: 100%;
            width: 450px;
            height: 550px;
            background-color: #1f2a40d6;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 1rem;
        }

        h2{ margin-top: 2rem; }

        h2, h3 {
            font-size: 2.8rem;
            line-height: 1.8;
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        h3 {
            font-size: 1.8rem;
            line-height: 3;
        }

        .input-field {
            width: 100%;
            height: 70%;
            background-color: #d8e6f386;
            border: none;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 1rem;
            color: #1f2a40d6;
            outline: none;
        }

        .input-field::placeholder {
            color: #1f2a40d6;   
            font-weight: 500;
        }

        .input-field:focus {
            color: #FFFFFF;   
            font-weight: 600;
        }

        .submit-btn {
            background-color: #1f2a40d6;
            color: #FFFFFF;
            border: none;
            border-radius: 50px;
            padding: 0rem 3rem;
            font-size: 1.2rem;
            cursor: pointer;
            margin-top: 0.5rem;
            font-weight: 500;   
        }

        .submit-btn:hover{
            background-color: #d8e6f3;
            color: #1f2a40d6;
        }
    </style>
</head>
<body>
    <main class="card-container">
        <div class="container-form">
            <h2>Fórum Informá
                <h3>Administração

            <form action="#" method="POST">
                <input type="text" class="input-field" placeholder="nome" required>
                <input type="password" class="input-field" placeholder="senha" required> 
                
                <button type="submit" class="submit-btn">Login</button>
            </form>

        </div>
    </main>
   
    <footer class="footer mt-auto py-5 text-black">
        <div class="container text-center">
            <span>&copy; 2025 Todos os direitos reservados.</span>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>