<div>
    <style>
        .page-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem; 
            min-height: 75vh; 
        }

        .panel {
            width: 100%;
            max-width: 1000px;
            background-color: #f8f9fa; 
            border-radius: 2rem; 
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .search-bar {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .search-bar .form-control {
            flex-grow: 1;
            background-color: #6B7A8F;
            border: none;
            border-radius: 50px;
            height: 50px;
            color: #FFFFFF;
            padding-left: 1.5rem;
            font-size: 1rem;
        }
        .search-bar .form-control::placeholder { color: rgba(255, 255, 255, 0.7); }
        .search-bar .btn-search {
            width: 50px; height: 50px;
            flex-shrink: 0;
            border-radius: 50%;
            background-color: #6B7A8F;
            color: #FFFFFF;
            border: none;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
        }

        .users-list {
            background-color: #FFFFFF;
            border-radius: 1rem;
            padding: 1.5rem;
        }
        .user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #6B7A8F;
            color: #FFFFFF;
            padding: 0.75rem 0.75rem 0.75rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .user-item:last-child { margin-bottom: 0; }
        .user-item .btn-options {
            width: 40px; height: 40px;
            border-radius: 50%;
            background-color: #FFFFFF;
            color: #6B7A8F;
            border: none;
            display: grid;
            place-items: center;
        }

        #suspendUserModal .modal-content {
            background-color: #3B465A;
            color: #FFFFFF;
            border-radius: 1rem;
            border: none;
        }
        #suspendUserModal .modal-header, #suspendUserModal .modal-footer { border: none; }
        #deleteUserModal .modal-header, #deleteUserModal .modal-footer { border: none; }
        #suspendUserModal .btn-close, #deleteUserModal .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
        
        .suspension-options {
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 1rem 0;
            margin-left: -2rem;
        }
        .suspension-options .form-check-input { display: none; }

        .suspension-options .form-check-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            font-size: 0.9rem;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        .suspension-options .form-check-label:hover { opacity: 1; }

        .suspension-options .form-check-label::before {
            content: '';
            display: block;
            width: 22px;
            height: 22px;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            margin-bottom: 0.5rem;
            background-color: transparent;
            transition: all 0.2s;
        }

        .suspension-options .form-check-input:checked + .form-check-label::before {
            background-color: #FFFFFF;
            box-shadow: inset 0 0 0 4px #3B465A;
        }
        .suspension-options .form-check-input:checked + .form-check-label {
            opacity: 1;
            font-weight: bold;  
        }
        
        #suspendUserModal .modal-footer,  #deleteUserModal .modal-footer{
            border: none;
            justify-content: center;
            padding-bottom: 1.5rem;
        }
        #suspendUserModal .btn-confirm {
            background-color: #6B7A8F;
            color: #FFFFFF;
            border: none;
            font-size: 1.2rem;
            border-radius: 0.5rem;
            width: 8rem;
            height: 5rem;
        }

        #deleteUserModal .modal-content {
            background-color: #3B465A;
            color: #FFFFFF;
            border-radius: 1rem;
            border: none;
        }

         #deleteUserModal .btn-confirm {
            background-color: #6B7A8F;
            color: #FFFFFF;
            border: none;
            font-size: 1.2rem;
            border-radius: 0.5rem;
            width: 8rem;
            height: 3rem;
            margin-left: 21rem;
        }
        
    </style>

     @if(session()->has('message'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('message') }}
        </div>
    @endif

    <div class="page-container">
        <div class="panel">
            <div class="search-bar">
                <input wire:model.live.debounce.200ms="searchTerm"
                    type="text" class="form-control" placeholder="pesquisar usuários">
            </div>

            <div class="users-list">
                @foreach($usuarios as $usuario)
                    <div class="user-item">
                        <span>{{ $usuario->name }}  |  {{ $usuario->type }}</span>
                        <div class="d-flex align-items-center gap-2">
                            <button wire:click="delete('{{ $usuario->_id }}')" class="btn btn-options" aria-label="Opções">
                                <i class="bi bi-trash3"></i>
                            </button>
                            <button wire:click="suspend('{{ $usuario->_id }}')" class="btn btn-options" aria-label="Opções">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
        
    @if($showSuspensionModal)
         <div class="modal fade show" id="suspendUserModal" tabindex="-1" style="display: block;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="suspendUserModalLabel">Suspender {{ $name }} ?</h1>
                        <button wire:click="closeModal" type="button" class="btn-close" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="suspension-options">
                            <div class="form-check">
                                <input wire:model="suspensionTime" class="form-check-input" type="radio" name="suspensionTime" id="time1" value="7d" checked>
                                <label class="form-check-label" for="time1">1 semana</label>
                            </div>
                            <div class="form-check">
                                <input wire:model="suspensionTime" class="form-check-input" type="radio" name="suspensionTime" id="time2" value="15d">
                                <label class="form-check-label" for="time2">15 dias</label>
                            </div>
                            <div class="form-check">
                                <input wire:model="suspensionTime" class="form-check-input" type="radio" name="suspensionTime" id="time3" value="1m">
                                <label class="form-check-label" for="time3">1 mês</label>
                            </div>
                        </div>
                        @if ($suspensoAte) 
                            <p>O usuário <strong> {{ $name }} </strong> está suspenso até a data de <strong> {{ $suspensoAte->format('d/m/Y') }} </strong>.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button wire:click="removeSuspension" type="button" class="btn btn-confirm">Remover Suspensão</button>
                        <button wire:click="confirmSuspension" type="button" class="btn btn-confirm">Suspender</button>
                    </div>
                </div>
            </div>
    @endif

    @if($showDeleteModal)
        <div class="modal fade show" id="deleteUserModal" tabindex="-1" style="display: block;">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content conteudo">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmar Exclusão</h5>
                            <button wire:click="closeModal" type="button" class="btn-close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Você tem certeza que deseja excluir o usuário <strong> {{ $name }} </strong> ?</p>
                        </div>
                        <div class="modal-footer">
                            <button wire:click="confirmDelete" type="button" class="btn-confirm">Sim</button>
                        </div>
                    </div>
                </div>
            </div>
    @endif
        
    </div>
    </div>