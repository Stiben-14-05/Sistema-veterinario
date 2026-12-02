<?php
namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'propietario';

    protected array $rules = [
        'name'     => 'required|string|min:3|max:100',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
        'role'     => 'required|in:admin,veterinario,recepcionista,propietario',
    ];

   
    public function crearUsuario(): void
    {
        $this->validate();

        User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => Hash::make($this->password),
            'role'     => $this->role,
        ]);

        $this->reset(['name', 'email', 'password']);
        $this->role = 'propietario';
        session()->flash('success', 'Usuario creado y asignado al sistema.');
    }

   
    public function render(): View
    {
        $usuarios = User::orderBy('id')->get();
        return view('livewire.admin.gestion-usuarios', compact('usuarios'));
    }
}
?>

<div>
    h1>Gestión de Usuarios</h1>
    <form wire:submit.prevent="crearUsuario">
        <div>
            <label for="name">Nombre:</label>
            <input type="text" id="name" wire:model="name">
            @error('name') <span class="error">{{ $message }}</span> @enderror
</div>