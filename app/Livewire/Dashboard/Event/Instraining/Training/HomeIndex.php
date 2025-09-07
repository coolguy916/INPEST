<?php

namespace App\Livewire\Dashboard\Event\Instraining\Training;

use Carbon\Carbon;
use Livewire\WithFileUploads;
use Livewire\Component;
use App\Models\KodeUndangan;
use App\Models\BuktiPembayaran;
use Illuminate\Support\Facades\Auth;
use App\Models\Event\Inshow\KuotaInvisday;
use App\Models\Event\Inshow\PesertaInvisday;
use App\Models\Event\Instraining\PesertaTraining;

class HomeIndex extends Component
{

    // use LivewireAlert;
    use WithFileUploads;

    // Variable model untuk pendaftar umum
    public $nama_lengkap = [], $peserta_wa = [], $nama_pendamping, $pendamping_wa, $asal_sekolah, $link_drive;
    // Variable model untuk pendaftar undangan
    public $nama_lengkap_undangan = [], $peserta_wa_undangan = [], $asal_sekolah_undangan, $link_drive_undangan;
    // Variable model untuk upload image bukti pembayaran
    public $kode_undangan, $message, $status;

    public function store_umum() {
        // $this->validate([
        //     'nama_lengkap' => 'required',
        //     'peserta_wa' => 'required',  
        //     'nama_pendamping' => 'required',
        //     'pendamping_wa' => 'required',
        //     'asal_sekolah' => 'required',
        //     'link_drive' => 'required',
        // ]);

        try {
            $mergedNames = implode(',', $this->nama_lengkap_undangan);
            $mergedPhone = implode(',', $this->peserta_wa_undangan);

            $data = PesertaTraining::create([
                'user_id' => Auth::user()->id,
                'tipe_peserta' => "umum",
                'nama_lengkap' => json_encode($mergedNames),
                'peserta_wa' => json_encode($mergedPhone),
                'nama_pendamping' => "-",
                'pendamping_wa' => "-",
                'asal_sekolah' => $this->asal_sekolah,
                'link_drive' => $this->link_drive,
            ]);

            session()->flash('status', 'Berhasil terdaftar!');
            return $this->redirect('/dashboard/event/instraning/training');

        }catch (\Exception $exception){
            insert_errorlog('Store Peserta Umum TRAINING', $exception->getMessage());
            session()->flash('status', 'Terjadi Kesalahan!');
            return $exception->getMessage();
        }
    }

    public function store_undangan() {
        // $this->validate([
        //     'nama_lengkap' => 'required',
        //     'peserta_wa' => 'required',
        //     'nama_pendamping' => 'required',
        //     'pendamping_wa' => 'required',
        //     'asal_sekolah' => 'required',
        //     'link_drive' => 'required',
        // ]);

        try {
            $mergedNames = implode(',', $this->nama_lengkap_undangan);
            $mergedPhone = implode(',', $this->peserta_wa_undangan);
            $kode_unik = KodeUndangan::where("user_id", Auth::user()->id)->first();

            $data = PesertaTraining::create([
                'user_id' => Auth::user()->id,
                'tipe_peserta' => "undangan",
                'nama_lengkap' => json_encode($mergedNames),
                'peserta_wa' => json_encode($mergedPhone),
                'nama_pendamping' => $this->nama_pendamping,
                'pendamping_wa' => $this->pendamping_wa,
                'asal_sekolah' => $this->asal_sekolah_undangan,
                'link_drive' => $this->link_drive_undangan,
            ]);

            session()->flash('status', 'Berhasil terdaftar!');
            return $this->redirect('/dashboard/event/instraning/training');

        }catch (\Exception $exception){
            insert_errorlog('Store Peserta Undangan TRAINING', $exception->getMessage());
            session()->flash('status', 'Terjadi Kesalahan!');
            return $exception->getMessage();
        }
    }

    public function check_kode()
    {
        $this->message = null;
        $this->status = null;
        
        $this->validate([
            'kode_undangan' => 'required|string',
        ]);

        $invitation = KodeUndangan::where('unique_code', $this->kode_undangan)
                                ->where('is_used', false) // Pastikan kode belum digunakan
                                ->first();
        
        if ($invitation) {
            // Cek apakah undangan masih berlaku
            $this->message = 'Kode valid! Anda dapat melanjutkan pendaftaran.';
            $this->status = 'valid'; // Kode valid
            $invitation->is_used = true;
            $invitation->user_id = Auth::user()->id;
            $invitation->used_at = Carbon::now();
            $invitation->save();
        } else {
            $this->message = 'Kode undangan tidak valid atau sudah digunakan.';
            $this->status = 'invalid'; // Kode tidak valid atau sudah digunakan
        }
    }

    public function render()
    {
        $peserta = PesertaTraining::where('user_id', Auth::user()->id)->first();
        $kode_unik = KodeUndangan::where("user_id", Auth::user()->id)->first();
        $data = [
            'peserta' => $peserta,
            'kode_unik' => $kode_unik,
        ];
        
        return view('livewire.dashboard.event.instraining.training.home-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
