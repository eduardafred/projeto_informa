@extends('site.layouts.aluno')

@section('content')

<style>

    .form-card-container {
        padding-top: 5vh;
        padding-bottom: 5vh;
    }

    .form-card {
        background-color: #FFFFFF;
        border-radius: 25px;
        padding: 1.25rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-header-custom {
        background-color: #7D93B0; 
        color: #FFFFFF;
        border-radius: 20px; 
        padding: 3rem;
        flex-grow: 1; 
    }

    .card-header-custom h5 {
        font-weight: 600;
        margin-bottom: 1.5rem;
      
    }

    .card-header-custom p {
        font-size: 1rem;
        opacity: 0.8;
        margin: 0;
    }

    .card-button {
        display: block;
        background-color: #7D93B0;
        color: #FFFFFF;
        text-align: center;
        text-decoration: none;
        padding: 1rem;
        margin-top: 2rem; 
        border-radius: 50px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    
    .card-button:hover {
        background-color: #6a819e; 
        color: #FFFFFF;
    }

    
    .star-rating {
        display: flex;
        gap: 0.25rem; 
        font-size: 1.7rem; 
    }

</style>

<div class="container form-card-container">
    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="form-card">
                <div class="card-header-custom">
                    <h5>Nome do formulário</h5>
                    <p>data</p>
                </div>
                <a href="#" class="card-button"  data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções">Responder</a>
            </div>
        </div>

    </div>
</div>

        <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                    <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalLabel">Avaliação de Conteúdo</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p>A administração faz pesquisas de conteúdo a fim de analisar a satisfação dos usuários do sistema. É através deste que melhorias 
                    são efetuadas, sua resposta é de extrema importância!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-confirm" data-bs-dismiss="modal">
                    <div class="star-rating">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= 3) 
                                <i class="bi bi-star-fill"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                </button>
            </div>
            </div>
        </div>
            
@endsection