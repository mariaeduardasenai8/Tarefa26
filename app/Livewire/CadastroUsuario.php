<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

#[Layout('layouts.app')]
class CadastroUsuario extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
public $password_confirmation = '';
    public $successMessage = '';

    protected function rules()
{
    return [
        'name' => 'required|min:3|max:100',
        'email' => [
            'required',
            'email',
            'regex:/\.com$/i',
            'unique:users,email',
        ],
        'password' => 'required|min:8|confirmed',
    ];
}

    public function save()
    {
        $this->successMessage = '';

        $validated = $this->validate();

        User::create([
    'name' => $validated['name'],
    'email' => $validated['email'],
    'password' => Hash::make($validated['password']),
]);

$this->reset([
    'name',
    'email',
    'password',
    'password_confirmation'
]);

$this->successMessage = 'Usuário cadastrado com sucesso!';
        $this->successMessage = 'Usuário cadastrado com sucesso!';
    }
public function render()
{
    return view('livewire.cadastro-usuario');
}
}
