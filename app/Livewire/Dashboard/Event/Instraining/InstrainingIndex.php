<?php

namespace App\Livewire\Dashboard\Event\Instraining;

use Livewire\Component;

class InstrainingIndex extends Component
{
    public function render()
    {

        $data = [];
        
        return view('livewire.dashboard.event.instraining.instraining-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
