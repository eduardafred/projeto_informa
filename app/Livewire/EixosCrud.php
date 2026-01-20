<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Eixo;

class EixosCrud extends Component
{
    public $eixos;
    public $name;
    public $eixo_id;

    public bool $showModal = false;
    public bool $showDeleteModal = false;

    // Regras de validação
    protected $rules = [
        'name' => 'required|string|max:20',
    ];

    public function mount()
    {
        $this->loadEixos();
    }

    public function create()
    {
        $this->reset(['name', 'eixo_id']);
        $this->showModal = true;
    }

    public function edit(Eixo $eixo)
    {
        $this->eixo_id = $eixo->_id;
        $this->name = $eixo->name;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->eixo_id) {
            
            $eixo = Eixo::find($this->eixo_id);
            $eixo->update(['name' => $this->name]);
        } else {
            Eixo::create(['name' => $this->name]);
        }

        session()->flash('message', 'Eixo salvo com sucesso!');
        $this->closeModal();
    }

    public function delete(Eixo $eixo)
    {
        $this->eixo_id = $eixo->_id;
        $this->name = $eixo->name;
        $this->showDeleteModal = true;
    }

    public function confirmDelete()
    {
        Eixo::find($this->eixo_id)->delete();
        session()->flash('message', 'Eixo excluído com sucesso!');
        $this->closeModal();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->showDeleteModal = false;
        $this->loadEixos();
    }

    public function loadEixos()
    {
        $this->eixos = Eixo::orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.eixos-crud');
    }

}
