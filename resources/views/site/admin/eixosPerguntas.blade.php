@extends('site.layouts.admin')

@section('content')
    <style>

        .eixo-card {
            background-color: #6B7A8F;
            border-radius: 1.5rem; 
            padding: 1rem; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .eixo-card .inner-box {
            background-color: #FFFFFF;
            border-radius: 1rem;
            overflow: hidden;
            display: flex;
            align-items: stretch; 
            min-height: 100px; 
        }
        
        .eixo-card .eixo-nome {
            padding: 1rem; 
            color: #333;
            display: flex;
            align-items: center;
        }
        
        .eixo-card .actions {
            background-color: #3B465A;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            gap: 1rem;
            margin-left: auto;
        }

        .eixo-card .action-icon {
            background-color: #FFFFFF;
            color: #3B465A;
            width: 50px;
            height: 50px;
            border-radius: 5px;
            display: grid;
            place-items: center;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .eixo-card .action-icon:hover {
            background-color: #e0e0e0;
        }

        .btn-float {
            margin-left: 18rem;
            margin-top: 3rem;
            bottom: 80px;
            width: 120px;
            height: 120px;
            background-color: #3B465A;
            color: #FFFFFF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
            text-decoration: none;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .btn-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            color: #FFFFFF;
        }

        
        #modal .modal-content {
            background-color: #FFFFFF;
            color: #3B465A;
            border: none;
        }
           
        #modal .btn-confirm {
            background-color: #1f2a40;
            color: #FFFFFF;
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 2rem;

        }

    </style>

    <main class="container py-5">

     @if(session('message'))
    <div style="color: green; margin-bottom: 15px;">
        {{ session('message') }}
    </div>
    @endif
        <div class="row g-4">
            @foreach($eixos as $eixo)
                <div class="col-12 col-lg-6">
                    <div class="eixo-card">
                        <div class="inner-box">
                            <div class="eixo-nome">{{ $eixo->name }}</div>
                                <div class="actions">
                                    <a href="{{ route('site.AddEixo') }}" class="action-icon" aria-label="Editar">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    @if(old('eixo_id') == $eixo->_id) selected 
                                    @endif>
                                    <a href="#" value="{{ $eixo->_id }}" class="action-icon" aria-label="Excluir" data-bs-toggle="modal" data-bs-target="#modal" aria-label="Opções">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
            @endforeach
            <a href="{{ route('site.AddEixo') }}" class="btn-float" aria-label="Adicionar novo eixo">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div> 

        <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalLabel">Excluir este eixo de perguntas?</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-confirm" data-bs-dismiss="modal">Excluir</button>
                    </div>
                </div>
            </div>
        </div>
    </main>    
@endsection