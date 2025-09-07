<?php

namespace App\Livewire\Dashboard\Home;

use Livewire\Component;

class HomeIndex extends Component
{
    public function render()
    {
        $data = [];
        
        return view('livewire.dashboard.home.home-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
