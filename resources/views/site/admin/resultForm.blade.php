@extends('site.layouts.admin')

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

</style>

<div class="container form-card-container">
    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="form-card">
                <div class="card-header-custom">
                    <h5>Nome do formulário</h5>
                    <p>data</p>
                </div>
                <a href="#" class="card-button">Ver respostas...</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="form-card">
                <div class="card-header-custom">
                    <h5>Nome do formulário</h5>
                    <p>data</p>
                </div>
                <a href="#" class="card-button">Ver respostas...</a>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="form-card">
                <div class="card-header-custom">
                    <h5>Nome do formulário</h5>
                    <p>data</p>
                </div>
                <a href="{{ route('site.respForm') }}" class="card-button">Ver respostas...</a>
               
            </div>
        </div>

    </div>
</div>
            
@endsection