<?php

namespace App\Livewire\Dashboard\Event\Income\Inskill;

use Livewire\Component;
use App\Models\BuktiPembayaran;
use Illuminate\Support\Facades\Auth;
use App\Models\Event\Income\FileInskill;
use App\Models\Event\Income\PesertaInskill;
use App\Models\Event\KartuIdentitasPeserta;
use Livewire\WithFileUploads;

/*
    ini kuganti storeAs mas nanti bisa diganti kalau itemnya gaada atau pathnya salah
*/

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
    $subtema, 
    $link_drive,
    $ktp_ketua,
    $ktp_anggota,
    $file_ppt,
    $file_komitmen,
    $bukti_pembayaran;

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

        
        // $this->validate([
        //     'bukti_pembayaran' => 'required|file|mimes:jpg,png,jpeg,pdf|max:5120', // Maksimal ukuran gambar 5MB
        // ]);

        try {
            $mergedNames = implode(',', $this->nama_lengkap);
            $mergedPhone = implode(',', $this->peserta_wa);

            // Simpan file ke direktori 'public/uploads'
            $fileName = 'KARTU_PESERTA_INSKILL_' . time() . '.' . $this->ktp_ketua->getClientOriginalExtension();
            $kartuKetua = $this->ktp_ketua->storeAs('public/uploads/kartu_identitas', $fileName);

            $getFileKetua = KartuIdentitasPeserta::create([
                'path' => $kartuKetua,
            ])->id;

            // Simpan file ke direktori 'public/uploads'
            if ($this->ktp_anggota) {
                $fileName = 'KARTU_PESERTA_INSKILL_' . time() . '.' . $this->ktp_anggota->getClientOriginalExtension();
                $kartuAnggota = $this->ktp_anggota->storeAs('public/uploads/kartu_identitas', $fileName);

                $getFileAnggota = KartuIdentitasPeserta::create([
                    'path' => $kartuAnggota,
                ])->id;
            }else {
                $getFileAnggota = null;
            }

            // Simpan file ke direktori 'public/uploads/bukti_pembayaran'
            $fileName = 'BUKTI_PEMBAYARAN_INSKILL_' . time() . '.' . $this->bukti_pembayaran->getClientOriginalExtension();
            $path = $this->bukti_pembayaran->storeAs('public/uploads/bukti_pembayaran', $fileName);

            $getBukti = BuktiPembayaran::create([
                'path' => $path,
                'status' => 0,
            ])->id;


            $data = PesertaInskill::create([
                'user_id' => Auth::user()->id,
                'ktp_ketua_id' => $getFileKetua,
                'ktp_anggota_id' => $getFileAnggota,
                'file_id' => null,
                'pembayaran_id' => $getBukti,
                'nama_tim' => $this->nama_tim,
                'subtema' => $this->subtema,
                'asal_sekolah' => $this->asal_sekolah,
                'nama_lengkap' => json_encode($mergedNames),
                'peserta_wa' => json_encode($mergedPhone),
                'link_drive' => $this->link_drive,
            ]);

            session()->flash('status', 'Berhasil terdaftar!');
            return $this->redirect('/dashboard/event/income/inskill');

        }catch (\Exception $exception){
            insert_errorlog('Store Peserta INSKILL', $exception->getMessage());
            session()->flash('status', 'Terjadi Kesalahan!');
            return $exception->getMessage();
        }
    }

    public function uploadFilePeserta()
    {
        // Validasi gambar
        // $this->validate([
        //     'file_ppt' => 'required|file|mimes:pptx,ppt|max:10240', // Maksimal ukuran gambar 5MB
        //     'file_komitmen' => 'required|file|mimes:pdf|max:10240', // Maksimal ukuran gambar 5MB
        // ]);

        // Simpan file ke direktori 'public/uploads/event/income/inskill'
        $fileName = 'FILE_PPT_INOVASI' . time() . '.' . $this->file_ppt->getClientOriginalExtension();
        $pathInovasi = $this->file_ppt->storeAs('public/uploads/event/income/inskill/file', $fileName);

        // Simpan file ke direktori 'public/uploads/event/income/inskill'
        $fileName = 'FILE_SURAT_KOMITMEN' . time() . '.' . $this->file_komitmen->getClientOriginalExtension();
        $pathKomitmen = $this->file_komitmen->storeAs('public/uploads/event/income/inskill/file', $fileName);

        $getFile = FileInskill::create([
            'ppt_inovasi' => $pathInovasi,
            'surat_komitmen' => $pathKomitmen,
        ])->id;

        PesertaInskill::where('user_id', Auth::user()->id)->update([
            'file_id' => $getFile,
        ]);

        session()->flash('message', 'File berhasil disimpan!');
    }

    public function render()
    {
        $peserta = PesertaInskill::where('user_id', Auth::user()->id)->first();
        $data = [
            'peserta' => $peserta,
        ];
        
        return view('livewire.dashboard.event.income.inskill.home-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
