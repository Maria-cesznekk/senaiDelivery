<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AdminIndexe extends Component
{
    use WithPagination;

    public $pesquisa = '';
    public $situacao = 'ativos';

    public function administradores()
    {
        //filtro por tipo de usuario
        $admins = User::where('tipo', User::TIPO_ADMIN);

        //onlytrshed retorna somente os excluidos, withtrashed retorna todos
        if ($this->situacao == 'excluidos') {
            $admins->onlyTrashed();
        } else if ($this->situacao == 'todos') {
            $admins->withTrashed();
        }

        $admins->where('nome', 'like', '%' . $this->pesquisa . '%')
            ->orWhere('email', 'like', '%' . $this->pesquisa . '%');

        return $admins->paginate(10);
    }

    public function render()
    {
        return view('livewire.admin.admin-indexe')
            ->layout('layouts.app', ['title' => 'Administradores', 'admin' => true]);
    }
}
