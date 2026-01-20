@extends('site.layouts.aluno')

@section('content')
    <style>
        .main-content {
            display: flex;
            justify-content: center; 
            align-items: center;   
            min-height: 80vh; 
            padding: 2rem 0;  
        }

        .main-content .container {
            max-width: 700px; 
        }

        .theme-adder-container {
            background-color: #788a9c; 
            border-radius: 60px;    
            padding: 70px;             
            display: vertical;             
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); 
        }

        .theme-input {
            width: 100%;              
            padding: 50px;          
            outline: none;          
            word-break: break-word; 
            border: none;           
            border-radius: 10px;    
            font-size: 20px;        
        }

        .add-button {
            width: 20%;              
            margin-left: 80%;
            background-color: #1f2a40;  
            color: white;              
            height: 80px;               
            margin-top: 10px;
            border-radius: 50px;        
            border: none;               
            font-size: 2rem;            
            cursor: pointer;            
            display: flex;
            justify-content: center;
            align-items: center;  
        }

        .add-button:hover {
            background-color: #2a3a57; 
        }

        .eixo, .option { 
            background-color: white;
            color: #6B7A8F;
            border: transparent;
            padding: 1.5rem;
            border-radius: 50px;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); 
        }

    </style>
    
    <main class="main-content">

    @if(session('message'))
    <div style="color: green; margin-bottom: 15px;">
        {{ session('message') }}
    </div>
    @endif

        <div class="container">
            <form action="{{ route('question.store') }}" method="POST">
                @csrf
                <div class="eixo">
                    <select id="eixo_id" name="eixo_id" class="form-control" required>
                        <option value="">Selecione um Eixo</option>
                        
                        @foreach($eixos as $eixo)
                            <option value="{{ $eixo->_id }}">{{ $eixo->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="theme-adder-container">
                    <textarea id='content' name='content' class="theme-input" placeholder="Pergunta"></textarea>
                    <div><button type="submit" class="add-button"><i class="bi bi-plus-lg"></i></button> </div>
                    @error('content')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                </div>
                
            </form>

        </div>

    </main>
@endsection