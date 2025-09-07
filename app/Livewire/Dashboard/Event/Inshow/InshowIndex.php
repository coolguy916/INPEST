<?php

namespace App\Livewire\Dashboard\Event\Inshow;

use Livewire\Component;

class InshowIndex extends Component
{
    public function render()
    {
        $data = [];
        
        return view('livewire.dashboard.event.inshow.inshow-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
