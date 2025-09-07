<?php

namespace App\Livewire\Auth\Login;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LoginIndex extends Component
{
    public $form = [
        'email'   => '',
        'password'=> '',
    ];

   public function store()
{
    try {
        $this->validate([
            'form.email'    => 'required|email',
            'form.password' => 'required',
        ]);

        if (Auth::attempt($this->form)) {
            return redirect()->route('dashboard.index');
        } else {
            session()->flash('error', 'Email or password is incorrect.');
            return redirect()->route('auth.login.index');
        }
    } catch (\Throwable $th) {
        session()->flash('error', 'An unexpected error occurred. Please try again later.');
        return redirect()->route('auth.login.index');
    }
}

    
    public function render()
    {
        $data = [];
        
        return view('livewire.auth.login.login-index', $data)
        ->extends('layouts.auth.app')->section('content');
    }
}
