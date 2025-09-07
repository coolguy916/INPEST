<?php

namespace App\Livewire\Dashboard\Event\Income\Inspection;

use Livewire\Component;
use App\Models\BuktiPembayaran;
use Illuminate\Support\Facades\Auth;
use App\Models\Event\Income\FileInspection;
use App\Models\Event\Income\PesertaInspection;
use App\Models\Event\KartuIdentitasPeserta;
use Livewire\WithFileUploads;

class HomeIndex extends Component
{
    // use LivewireAlert;
    use WithFileUploads;

    // Variable model untuk pendaftar umum
    public 
    $nama_lengkap = [], 
    $peserta_wa = [], 
    $nama_tim, 
    $asal_sekolah, 
    $link_drive,
    $subtema,
    $file_abstrak,
    $file_komitmen,
    $file_paper,
    $bukti_pembayaran,
    $pembayaran,
    $judul,
    $email;

    public function store() {
        // $this->validate([
        //     'nama_tim' => 'required',
        //     'subtema' => 'required',
        //     'nama_lengkap' => 'required',
        //     'peserta_wa' => 'required',
        //     'asal_sekolah' => 'required',
        //     'link_drive' => 'required',
        //     'ktp_ketua' => 'required|file|mimes:jpg,png,pdf|max:5120', // Maksimal ukuran gambar 5MB
        //     'ktp_anggota' => 'required|file|mimes:jpg,png,pdf|max:5120', // Maksimal ukuran gambar 5MB
        // ]);

        try {
            $mergedNames = implode(',', $this->nama_lengkap);
            $mergedPhone = implode(',', $this->peserta_wa);

            $data = PesertaInspection::create([
                'user_id' => Auth::user()->id,
                'pembayaran_id' => 1,
                'file_id' => null,
                'nama_tim' => $this->nama_tim,
                'nama_lengkap' => json_encode($mergedNames),
                'peserta_wa' => json_encode($mergedPhone),
                'judul' => "",
                'subtema' => "",
                'email' => "",
                'asal_sekolah' => $this->asal_sekolah,
                'link_drive' => $this->link_drive,
            ]);

            session()->flash('status', 'Berhasil terdaftar!');
            return $this->redirect('/dashboard/event/income/inspection');

        }catch (\Exception $exception){
            insert_errorlog('Store Peserta INSPECTION', $exception->getMessage());
            session()->flash('status', 'Terjadi Kesalahan!');
            return $exception->getMessage();
        }
    }

    public function uploadFilePeserta()
    {
        // Validasi gambar
        // $this->validate([
        //     'file_astrak' => 'required|file|mimes:pptx,ppt|max:10240', // Maksimal ukuran gambar 5MB
        //     'file_komitmen' => 'required|file|mimes:pdf|max:10240', // Maksimal ukuran gambar 5MB
        // ]);

        // Simpan file ke direktori 'public/uploads/event/income/inspection'
        $fileName = 'FILE_ABSTRAK_' . time() . '.' . $this->file_abstrak->getClientOriginalExtension();
        $pathAbstrak = $this->file_abstrak->storeAs('public/uploads/event/income/inspection', $fileName);

        // Simpan file ke direktori 'public/uploads/event/income/inspection'
        $fileName = 'FILE_SURAT_KOMITMEN_' . time() . '.' . $this->file_komitmen->getClientOriginalExtension();
        $pathKomitmen = $this->file_komitmen->storeAs('public/uploads/event/income/inspection', $fileName);  //dirubah jadi storeAs

        $getFile = FileInspection::create([
            'file_abstrak' => $pathAbstrak,
            'surat_komitmen' => $pathKomitmen,
            'full_paper' => null,
            'file_poster' => null,
        ])->id;

        PesertaInspection::where('user_id', Auth::user()->id)->update([
            'file_id' => $getFile,
            'judul' => $this->judul,
            // 'subtema' => $this->subtema,
        ]);

        session()->flash('message', 'File berhasil disimpan!');
    }
    
    public function updateSubtema($file_id)
    {
        // Simpan file ke direktori 'public/uploads/event/income/inspection'
        $fileName = 'FILE_FULLPAPER_' . time() . '.' . $this->file_paper->getClientOriginalExtension();
        $pathFullpaper = $this->file_paper->storeAs('public/uploads/event/income/inspection', $fileName);  //dirubah jadi storeAs
        
        // Simpan file ke direktori 'public/uploads'
        $fileName = 'BUKTI_PEMBAYARAN_INSPECTION_' . time() . '.' . $this->pembayaran->getClientOriginalExtension();
        $pathPembayaran = $this->pembayaran->storeAs('public/uploads/bukti_pembayaran', $fileName);
        
        FileInspection::where('id', $file_id)->update([
            'full_paper' => $pathFullpaper,
            'pembayaran' => $pathPembayaran,
        ]);
        
        PesertaInspection::where('file_id', $file_id)->update([
            'subtema' => $this->subtema,
            'email' => $this->email,
        ]);
        
        session()->flash('message', 'File berhasil disimpan!');
    }

    public function uploadAbstrak()
    {
        // Validasi gambar
        // $this->validate([
        //     'bukti_pembayaran' => 'required|file|mimes:jpg,png,pdf|max:5120', // Maksimal ukuran gambar 5MB
        // ]);

        // Simpan file ke direktori 'public/uploads'
        $fileName = 'BUKTI_PEMBAYARAN_INSKILL_' . time() . '.' . $this->bukti_pembayaran->getClientOriginalExtension();
        $path = $this->bukti_pembayaran->storeAs('public/uploads/bukti_pembayaran', $fileName);

        // Simpan file ke direktori 'public/uploads/event/income/inspection'
        $fileName = 'FILE_PAPER_' . time() . '.' . $this->file_paper->getClientOriginalExtension();
        $pathPaper = $this->file_paper->storeAs('public/uploads/event/income/inspection', $fileName);

        // Simpan file ke direktori 'public/uploads/event/income/inspection'
        $fileName = 'FILE_POSTER_' . time() . '.' . $this->file_poster->getClientOriginalExtension();
        $pathPoster = $this->file_poster->storeAs('public/uploads/event/income/inspection', $fileName);

        $getBukti = BuktiPembayaran::create([
            'path' => $path,
            'status' => 0,
        ])->id;

        PesertaInspection::where('user_id', Auth::user()->id)->update([
            'pembayaran_id' => $getBukti,
        ]);

        session()->flash('message', 'Bukti pembayaran berhasil disimpan!');
    }
        
    public function render()
    {
        $peserta = PesertaInspection::where('user_id', Auth::user()->id)->first();
        $data = [
            'peserta' => $peserta,
        ];
        
        return view('livewire.dashboard.event.income.inspection.home-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
