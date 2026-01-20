<div>
    <style>

        .card-container {
            margin: 4% auto; 
            display: flex; 
            flex-direction: row; 
            width: 100%;
            max-width: 900px;
            background-color: #FFFFFF;
            border-radius: 30px;
            overflow: hidden; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-section {
            flex: 1; 
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .info-section {
            flex: 1; 
            background-color: #1f2a40d6;
            color: #FFFFFF;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            border-top-right-radius: 0; 
            border-bottom-right-radius: 0;
        }
        
        .info-section h2 {
            font-size: 2rem;
            line-height: 1.2;
            margin-bottom: 2rem;
        }

        .input-field {
            width: 100%;
            background-color: #1f2a40d6; 
            border: none;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 1rem;
            color: #FFFFFF;
            outline: none; 
        }

        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .submit-btn {
            background-color: #FFFFFF;
            color: #1f2a40;
            border: none;
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            cursor: pointer;
            margin-top: 1rem;
            align-self: center; 
            transition: background 0.3s;
        }

        .submit-btn:hover{
            background-color: #2d3b55;
            color: #fff;
            box-shadow: 0 5px 15px #ffffff26;
        }

        .text-danger {
            color: #dc3545;
            font-size: 0.8rem;
            margin-bottom: 5px;
            display: block;
            text-align: left;
            width: 100%;
        }

    </style>
    
     @if(session()->has('message'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('message') }}
        </div>
    @endif
    <div class="card-container">

        <section class="info-section">
            <h2>Cadastro de Moderadores</h2>
            <button type="submit" class="submit-btn" wire:click="save">Enviar</button>
        </section>

        <section class="form-section">
            <form wire:submit.prevent="save">
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                <input wire:model="name" type="text" class="input-field" placeholder="nome" required>
                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                <input wire:model="email" type="email" class="input-field" placeholder="email" required>
                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                <input wire:model="password" type="password" class="input-field" placeholder="senha" required>
                @error('matricula') <span class="text-danger">{{ $message }}</span> @enderror
                <input wire:model="matricula" type="text" class="input-field" placeholder="matrícula" required>
            </form>
        </section>

    </div>
<div>