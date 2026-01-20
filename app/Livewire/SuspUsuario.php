<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Carbon\Carbon;

class SuspUsuario extends Component
{
    public $usuarios;
    public $usuario_id;
    public $name;
    public bool $showSuspensionModal = false;
    public bool $showDeleteModal = false;
    public string $suspensionTime = '7d';
    public string $searchTerm = '';
    public $suspensoAte = null;

    public function mount()
    {
        $this->loadUsuarios();
    }

    public function loadUsuarios()
    {
        $search = $this->searchTerm;

        $query = User::when($search, function ($query) use ($search) {
            $query->where('name', 'like', '%'.$search.'%');
        });

        $this->usuarios = $query->orderBy('created_at', 'desc')->get();
    }

    public function updatedSearchTerm()
    {
        $this->loadUsuarios();
    }

    public function delete(User $user)
    {
        $this->usuario_id = $user->_id;
        $this->name = $user->name;
        $this->showDeleteModal = true;
    }

    public function confirmDelete()
    {
        User::find($this->usuario_id)->delete();
        session()->flash('message', 'Usuário deletado com sucesso!');
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->reset(['usuario_id', 'name', 'suspensionTime', 'suspensoAte']);
        $this->showSuspensionModal = false;
        $this->showDeleteModal = false;
        $this->loadUsuarios();
    }

    public function suspend(User $user)
    {
        $this->usuario_id = $user->_id;
        $this->name = $user->name;

        if ($user->suspenso && $user->suspenso->isFuture()) {
            $this->suspensoAte = $user->suspenso;
        }

        $this->showSuspensionModal = true;
    }

    public function confirmSuspension()
    {
        $user = User::find($this->usuario_id);

        if (!$user) { 
            $this->closeModal(); 
            return; 
        }

        $suspensoPor = null;

        switch($this->suspensionTime){
            case '7d':
                $suspensoPor = now()->addDays(7);
                break;
            case '15d':
                $suspensoPor = now()->addDays(15);
                break;
            case '1m':
                $suspensoPor = now()->addDays(30);
                break;
        }

        if($suspensoPor){
            $user->update([
                'suspenso' => $suspensoPor
            ]);
            session()->flash('message', 'Usuário suspenso com sucesso!');
        }

        $this->closeModal();
    }

    
    public function removeSuspension()
    {
        $user = User::find($this->usuario_id);
        
        $user->update([
            'suspenso' => null
        ]);

        session()->flash('message', 'Usuário reativo');
        
        $this->closeModal();
    }   

    public function render()
    {
        return view('livewire.susp-usuario');
    }
}
