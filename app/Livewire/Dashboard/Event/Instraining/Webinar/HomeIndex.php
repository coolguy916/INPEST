<?php

namespace App\Livewire\Dashboard\Event\Instraining\Webinar;

use Livewire\Component;
use App\Models\PesertaWebinar;
use Illuminate\Support\Facades\Auth;

class HomeIndex extends Component
{
    public $nama_lengkap, $peserta_wa, $asal_sekolah, $link_drive;

    public function store() {
        $this->validate([
            'nama_lengkap' => 'required',
            'peserta_wa' => 'required',
            'asal_sekolah' => 'required',
            'link_drive' => 'required',
        ]);

        try {

            $data = PesertaWebinar::create([
                'user_id' => Auth::user()->id,
                'nama_lengkap' => $this->nama_lengkap,
                'peserta_wa' => $this->peserta_wa,
                'asal_sekolah' => $this->asal_sekolah,
                'link_drive' => $this->link_drive,
            ]);

            session()->flash('status', 'Berhasil terdaftar!');
            return $this->redirect('/dashboard/event/instraining/webinar');

        }catch (\Exception $exception){
            insert_errorlog('Store Peserta Webinar', $exception->getMessage());
            session()->flash('status', 'Terjadi Kesalahan!');
            return $exception->getMessage();
        }
    }

    public function render()
    {
        $peserta = PesertaWebinar::where('user_id', Auth::user()->id)->first();

        $data = [
            'peserta' => $peserta,
        ];
        
        return view('livewire.dashboard.event.instraining.webinar.home-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
