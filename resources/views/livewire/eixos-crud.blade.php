<div>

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

        
        .conteudo {
            background-color: #FFFFFF;
            color: #3B465A;
            border: none;
        }
           
        .btn-confirm {
            background-color: #1f2a40;
            color: #FFFFFF;
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 2rem;

        }

    </style>

    @if(session()->has('message'))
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
                                    <button wire:click="edit('{{ $eixo->_id }}')" class="action-icon" aria-label="Editar">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button wire:click="delete('{{ $eixo->_id }}')" class="action-icon" aria-label="Excluir">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
            @endforeach
            <a wire:click="create" class="btn-float" aria-label="Adicionar novo eixo">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div> 

    @if($showModal)
        <div class="modal fade show" tabindex="-1" style="display: block;">
            <div class="modal-dialog">
                <div class="modal-content conteudo">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $eixo_id ? 'Editar Eixo' : 'Criar Eixo' }}</h5>
                        <button wire:click="closeModal" type="button" class="btn-close"></button>
                    </div>
                    <form wire:submit.prevent="save">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nome</label>
                                <input wire:model.defer="name" type="text" class="form-control" id="name">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button wire:click="closeModal" type="button" class="btn btn-secondary">Cancelar</button>
                            <button type="submit" class="btn-confirm">Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    @if($showDeleteModal)
        <div class="modal fade show" tabindex="-1" style="display: block;">
            <div class="modal-dialog">
                <div class="modal-content conteudo">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmar Exclusão</h5>
                        <button wire:click="closeModal" type="button" class="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Você tem certeza que deseja excluir o eixo "{{ $name }}"?</p>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="closeModal" type="button" class="btn btn-secondary">Cancelar</button>
                        <button wire:click="confirmDelete" type="button" class="btn-confirm">Sim</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif
</div>
