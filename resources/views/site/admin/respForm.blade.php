@extends('site.layouts.admin')

@section('content')

<style>
    .responses-container {
        padding-top: 5vh;
    }

    .publish-bar {
        background-color: #FFFFFF;
        border-radius: 50px;
        padding: 0.75rem 1rem 0.75rem 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .publish-bar .form-title {
        font-weight: 600;
        color: #3B465A;
    }

    .publish-bar .btn-publish {
        background-color: #7D93B0;
        color: #FFFFFF;
        border: none;
        border-radius: 50px;
        font-weight: 700;
        padding: 0.75rem 2rem;
        transition: background-color 0.3s ease;
    }

    .publish-bar .btn-publish:hover {
        background-color: #6a819e;
    }

    .answers-list-container {
        background-color: #7D93B0;
        border-radius: 25px;
        padding: 2rem;
        margin-top: 2rem;
    }

    .answers-list-container ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 1.5rem; 
    }
    
    .answer-item {
        background-color: #FFFFFF;
        border-radius: 50px;
        padding: 1rem 2rem;
        color: #3B465A;
        font-weight: 500;
        font-size: 1.1rem;
    }
    
    .star-rating {
        display: flex;
        gap: 0.25rem; 
        font-size: 1.2rem; 
    }
</style>

<div class="container responses-container">
    
    <div class="publish-bar d-flex justify-content-between align-items-center">
        <span class="form-title">Nome do formulário - data</span>
    </div>

    <div class="answers-list-container">
        <ul>
            <li>
                <div class="answer-item d-flex justify-content-between align-items-center">
                    <span>usuário 1 (Nota: 5)</span>
                    
                    <div class="star-rating">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= 5) 
                                <i class="bi bi-star-fill"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                </div>
            </li>
            
            <li>
                <div class="answer-item d-flex justify-content-between align-items-center">
                    <span>usuário 2 (Nota: 3)</span>
                    <div class="star-rating">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= 3) 
                                <i class="bi bi-star-fill"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                </div>
            </li>

            <li>
                <div class="answer-item d-flex justify-content-between align-items-center">
                    <span>usuário 3 (Nota: 4)</span>
                    <div class="star-rating">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= 4) 
                                <i class="bi bi-star-fill"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                </div>
            </li>   
        </ul>
    </div>

</div>

@endsection