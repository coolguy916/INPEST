<?php

namespace App\Livewire\Dashboard\Event\Income;

use Livewire\Component;

class IncomeIndex extends Component
{
    public function render()
    {
        $data = [];
        
        return view('livewire.dashboard.event.income.income-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
