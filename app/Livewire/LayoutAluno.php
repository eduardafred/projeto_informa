<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Eixo;
use App\Livewire\Actions\Logout;

class LayoutAluno extends Component
{
    public $eixos;

    public function mount(){
        $this->loadEixos();
    }

     public function loadEixos()
    {
        $this->eixos = Eixo::orderBy('name')->get();
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.layout-aluno');
    }
}
