<div>

    <style>
        
        .page-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem; 
        }

        .panel {
            width: 95%;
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
        .search-bar .form-control::placeholder { 
            color: rgba(255, 255, 255, 0.7); 
        }

        .questions-list {
            background-color: #FFFFFF; 
            border-radius: 1rem;
            padding: 1.5rem;
        }
        .question-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #6B7A8F; 
            color: #FFFFFF; 
            padding: 0.75rem 0.75rem 0.75rem 1.5rem;
            border-radius: 50px; 
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .question-item:last-child { 
            margin-bottom: 0; 
        }
        .question-item .btn-options {
            width: 40px; 
            height: 40px;
            border-radius: 50%;
            background-color: #FFFFFF; 
            color: #6B7A8F; 
            border: none;
            display: grid;
            place-items: center;
        }

        #suspendModal .modal-content {
            background-color: #3B465A; 
            color: #FFFFFF;
            border-radius: 1rem;
            border: none;
        }
        #suspendModal .modal-header, #suspendModal .modal-footer { 
            border: none; 
        }
        #suspendModal .denuncias-count {
            color: rgba(255, 255, 255, 0.8);
            margin-top: 0.5rem;
            margin-bottom: 1.5rem;
        }
        #suspendModal .btn-confirm {
            background-color: #6B7A8F;
            color: #FFFFFF;
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            transition: background-color 0.2s;
        }
        #suspendModal .btn-confirm:hover { 
            background-color: #8494a8; 
        }
        #suspendModal .btn-close { 
            filter: invert(1) grayscale(100%) brightness(200%); 
        }
        
        .options {
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 1rem 0;
            margin-left: -2rem;
        }
        .options .form-check-input { display: none; }

        .options .form-check-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            font-size: 0.9rem;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        .options .form-check-label:hover { opacity: 1; }

        .options .form-check-label::before {
            content: '';
            display: block;
            width: 22px;
            height: 22px;
            border: 2px solid #6B7A8F;
            border-radius: 50%;
            margin-bottom: 0.5rem;
            background-color: transparent;
            transition: all 0.2s;
            color: #6B7A8F;
        }

        .options .form-check-input:checked + .form-check-label::before {
            background-color: #FFFFFF;
            box-shadow: inset 0 0 0 4px #6B7A8F;
        }
        .options .form-check-input:checked + .form-check-label {
            opacity: 1;
            color: #39414dff;
            font-weight: bold;  
        }
    </style>

    <div class="page-container">
        <div class="panel">
            <div class="search-bar">
                <input wire:model.live.debounce.200ms="searchTerm"
                 type="text" class="form-control" placeholder="pesquisar conteúdo">
            </div>

                <div class="options">
                    <div class="form-check">
                        <input  wire:model.live="filtroModel" class="form-check-input" type="radio" name="filtroModel" id="filtroTodos" value="todos" checked>
                            <label class="form-check-label" for="filtroTodos">Todos</label>
                    </div>
                    <div class="form-check">
                        <input  wire:model.live="filtroModel" class="form-check-input" type="radio" name="filtroModel" id="filtroPerguntas" value="perguntas">
                            <label class="form-check-label" for="filtroPerguntas">Perguntas</label>
                    </div>
                    <div class="form-check">
                        <input  wire:model.live="filtroModel" class="form-check-input" type="radio" name="filtroModel" id="filtroRespostas" value="respostas">
                            <label class="form-check-label" for="filtroRespostas">Respostas</label>
                    </div>
                </div>

                <div class="questions-list">
                
                @if(in_array($filtroModel, ['todos', 'perguntas']))
                    @forelse($questions as $question)
                        <div class="question-item">
                            <div class="question-content">{{ $question->content }}</div>

                            <button wire:click="deleteItem('{{ $question->_id }}', 'Question')"  class="btn btn-options">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                        @empty
                            <div class="list-group-item">Nenhuma pergunta denunciada.</div>
                    @endforelse
                @endif

                @if(in_array($filtroModel, ['todos', 'respostas']))
                    @forelse($replies as $reply)
                        <div class="question-item">
                            <div class="question-content">{{ $reply->content }}</div>

                            <button wire:click="deleteItem('{{ $reply->_id }}', 'Reply')"  class="btn btn-options">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                        @empty
                            <div class="list-group-item">Nenhuma resposta denunciada.</div>
                    @endforelse
                </div>
                @endif
        </div>
    </div>

    @if($showDeleteModal)
        <div class="modal fade show" id="suspendModal" tabindex="-1" style="display: block;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="suspendModalLabel">Suspender Conteúdo</h1>
                        <button wire:click="closeModal" type="button" class="btn-close" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="denuncias-count">Quantidade de denúncias: <strong>  </strong></p>
                        <p class="denuncias-count">Autor: <strong> {{ $userItemDelete }} </strong></p>
                        <button wire:click="confirmDelete" type="button" class="btn btn-confirm">Suspender</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif
</div>