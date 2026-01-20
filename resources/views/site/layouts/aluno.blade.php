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

        .nav-link{
           color: #d8e6f3;
        }

        .nav-link:hover{
            background-color: #d8e6f3;
            color:  #1f2a40;
        }

    </style>
</head>
<body class="bg-light">

    <div class="sidebar d-flex flex-column flex-shrink-0 p-3">
        <livewire:layout-aluno />
    </div>
    

    <div class="content-with-sidebar">            
        <main class="container-fluid my-4">
                @yield('content')
        </main>
    </div>

    <footer class="footer mt-auto py-5 text-black">
        <div class="container text-center">
            <span>&copy; 2025 Todos os direitos reservados.</span>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>