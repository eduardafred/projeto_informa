@extends('site.layouts.admin')

@section('content')
    <style>
        body {
            margin: 0; 
            background-color: #d8e6f3; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            height: 100vh; 
        }

        .main-content {
            display: flex;
            justify-content: center; 
            align-items: center;  
            height: 80vh; 
        }

        .theme-adder-container {
            background-color: #788a9c; 
            border-radius: 60px;       
            padding: 100px;             
            display: flex;            
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .theme-input {
            width: 500px;           
            padding: 80px;          
            border: none;          
            border-radius: 10px;    
            font-size: 16px;        
            margin-right: -40px;   
            outline: none;         
        }

        .add-button {
            background-color: #1f2a40;  
            color: white;               
            width: 150px;               
            height: 184px;               
            border-radius: 10px;     
            border: none;            
            font-size: 50px;         
            font-weight: 300;           
            cursor: pointer;           
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background-color 0.3s ease;
        }

        .add-button:hover {
            background-color: #2a3a57; 
        }

    </style>
    
    <main class="main-content">

        <form action="{{ route('site.AddEixo.form') }}" method="POST">
            @csrf
            <div class="theme-adder-container">
                <input type="text" name="name" class="theme-input" placeholder="Nome do eixo temático">
                <button type="submit" class="add-button">+</button>
            </div>
            @error('content')
                        <div style="color: red;">{{ $message }}</div>
            @enderror
        </form>

    </main>
@endsection