<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;

class ModeradorCrud extends Component
{
    public $moderadores;

    public $name;
    public $email;
    public $password;
    public $matricula;
    public $serie;


    protected function rules()
    {
        return[
            'name' => 'required|string|max:40',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'matricula' => 'required|string|max:16',
        ];
    }

   /* public function mount()
    {
        $this->loadModeradores;
    }

    public function loadModeradores()
    {
        $this->moderadores = User::where('type', 'moderador')->orderBy('name')->get();
    }*/

    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'matricula' => $this->matricula,
            'password' => $this->password,
            'type'=> 'moderador',
        ]);

        session()->flash('message', 'Moderador registrado com sucesso');

        return $this->redirect(route('site.SuspUsuario'));
    }

    public function render(){
        return view('livewire.moderador-crud');
    }
}