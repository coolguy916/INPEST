<?php

namespace App\Livewire\Auth\Register;

use App\Models\User;
use Livewire\Component;

class RegisterIndex extends Component
{

    public $form = [
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
    ];

   public function store()
{
    try {
        $this->validate([
            'form.email'    => 'required|email',
            'form.name'     => 'required',
            'form.password' => 'required|confirmed',
        ]);

        $user = User::create($this->form);
        $user->assignRole('USER');
        return redirect()->route('auth.login.index');

    } catch (\Throwable $th) {
        session()->flash('error', 'An unexpected error occurred. Please try again later.');
        return redirect()->route('auth.register.index');
    }
}

    public function render()
    {

        $data = [];
        
        return view('livewire.auth.register.register-index', $data)
        ->extends('layouts.auth.app')->section('content');
    }
}
