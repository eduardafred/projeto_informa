<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Reply;
use App\Models\Question;

class SuspConteudo extends Component
{
    public $questions;
    public $replies;

    public $itemDelete = null;
    public $modelItemDelete = null;
    public string $userItemDelete = '';
    public string $contentItemDelete = '';

    public bool $showDeleteModal = false;
    public string $searchTerm = '';
    public string $filtroModel = 'todos';

    public function mount()
    {
        $this->questions = collect();
        $this->replies = collect();

        $this->loadContent();
    }

    public function loadContent()
    {
        $search = $this->searchTerm;

        if(in_array($this->filtroModel, ['todos', 'perguntas'])){
            $this->questions = Question::with('user')->when($search, function ($query) use ($search) {
            $query->where('content', 'like', '%'.$search.'%');
            })->get();
        }

        if(in_array($this->filtroModel, ['todos', 'respostas'])){
            $this->replies = Reply::with('user')->when($search, function ($query) use ($search) {
            $query->where('content', 'like', '%'.$search.'%');
            })->get();   
        }     
    }

    public function updatedSearchTerm()
    {
        $this->loadContent();
    }

    public function updatedFiltroModel()
    {
        $this->loadContent();
    }

    public function deleteItem($modelId, $modelType)
    {
        if($modelType == 'Question'){
            $this->itemDelete = Question::with('user')->find($modelId);
        } elseif($modelType == 'Reply'){
            $this->itemDelete = Reply::with('user')->find($modelId);
        }
        
        if($this->itemDelete) {
            $this->contentItemDelete = $this->itemDelete->content;
            $this->userItemDelete = $this->itemDelete->user?->name;
            $this->showDeleteModal = true;
        }
    }

    public function confirmDelete()
    {
       if($this->itemDelete){
        $this->itemDelete->delete();
       }
       $this->closeModal();
    }

    public function closeModal()
    {
        $this->reset(['itemDelete', 'showDeleteModal', 'contentItemDelete']);
        $this->loadContent();
    }

    public function render()
    {
        return view('livewire.susp-conteudo');
    }
}
