<?php

namespace App\Livewire;

use Livewire\Component;

class ComingSoon extends Component
{
    public function render()
    {
        $data = [];

        return view('livewire.comingsoon.coming-soon-index', $data)->extends('layouts.comingsoon.app')->section('content');
    }
}
