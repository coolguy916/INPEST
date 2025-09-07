<?php

namespace App\Livewire\Dashboard\Event\Inshow\Invisday;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\KodeUndangan;
// use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithFileUploads;
use App\Models\BuktiPembayaran;
use Illuminate\Support\Facades\Auth;
use App\Models\Event\Inshow\KuotaInvisday;
use App\Models\Event\Inshow\PesertaInvisday;

class InvisdayIndex extends Component
{

    // use LivewireAlert;
    use WithFileUploads;

    // Variable model untuk pendaftar umum
    public $nama_lengkap, $peserta_wa, $nama_pendamping, $pendamping_wa, $asal_sekolah, $link_drive, $kuota_invisday_umum;
    // Variable model untuk pendaftar undangan
    public $nama_lengkap_undangan = [], $peserta_wa_undangan = [], $asal_sekolah_undangan, $link_drive_undangan, $kuota_invisday_undangan, $tanggal_undangan;
    // Variable model untuk upload image bukti pembayaran
    public $bukti_pembayarans, $bukti_pembayaran, $kode_undangan, $message, $status;

    public function store_umum() {
        // $this->validate([
        //     'nama_lengkap' => 'required',
        //     'peserta_wa' => 'required',
        //     'nama_pendamping' => 'required',
        //     'pendamping_wa' => 'required',
        //     'asal_sekolah' => 'required',
        //     'link_drive' => 'required',
        // ]);

        $this->validate([
            'bukti_pembayarans' => 'required|file|mimes:jpg,png,jpeg,pdf|max:5120', // Maksimal ukuran gambar 5MB
        ]);

        try {

            // Simpan file ke direktori 'public/uploads'
            $fileName = 'BUKTI_PEMBAYARAN_INVISDAY_' . time() . '.' . $this->bukti_pembayarans->getClientOriginalExtension();
            $path = $this->bukti_pembayarans->move(public_path('uploads/bukti_pembayaran'), $fileName);

            $getBukti = BuktiPembayaran::create([
                'path' => $path,
                'status' => 0,
            ])->id;

            $data = PesertaInvisday::create([
                'user_id' => Auth::user()->id,
                'kuota_id' => $this->kuota_invisday_umum,
                'pembayaran_id' => $getBukti,
                'tipe_peserta' => "umum",
                'nama_lengkap' => json_encode($this->nama_lengkap),
                'peserta_wa' => json_encode($this->peserta_wa),
                'nama_pendamping' => "-",
                'pendamping_wa' => "-",
                'asal_sekolah' => $this->asal_sekolah,
                'link_drive' => $this->link_drive,
            ]);

            if ($data) {
                $kuota = KuotaInvisday::where('id', $this->kuota_invisday_umum)->first();
                $kuota = $kuota->kuota - 1;
                KuotaInvisday::where('id', $this->kuota_invisday_umum)->update([
                    'kuota' => $kuota,
                ]);
            }

            session()->flash('status', 'Berhasil terdaftar!');
            return $this->redirect('/dashboard/event/inshow/invisday');

        }catch (\Exception $exception){
            insert_errorlog('Store Peserta Umum INVISDAY', $exception->getMessage());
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
            $id_kuota = KuotaInvisday::where(["tanggal" => $kode_unik->invitation_date, "tipe" => "undangan"])->first()->id;

            $data = PesertaInvisday::create([
                'user_id' => Auth::user()->id,
                'kuota_id' => $id_kuota,
                'pembayaran_id' => 1,
                'tipe_peserta' => "undangan",
                'nama_lengkap' => json_encode($mergedNames),
                'peserta_wa' => json_encode($mergedPhone),
                'nama_pendamping' => $this->nama_pendamping,
                'pendamping_wa' => $this->pendamping_wa,
                'asal_sekolah' => $this->asal_sekolah_undangan,
                'link_drive' => $this->link_drive_undangan,
            ]);

            if ($data) {
                $kuota = KuotaInvisday::find($id_kuota)->first();
                $kuota = $kuota->kuota - 1;
                KuotaInvisday::where('id', $id_kuota)->update([
                    'kuota' => $kuota,
                ]);
            }

            session()->flash('status', 'Berhasil terdaftar!');
            return $this->redirect('/dashboard/event/inshow/invisday');

        }catch (\Exception $exception){
            insert_errorlog('Store Peserta Undangan INVISDAY', $exception->getMessage());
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

    public function uploadBuktiPembayaran()
    {
        // Validasi gambar
        $this->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,png,pdf|max:5120', // Maksimal ukuran gambar 5MB
        ]);

        // Simpan file ke direktori 'public/uploads'
        $fileName = 'BUKTI_PEMBAYARAN_INVISDAY' . time() . '.' . $this->bukti_pembayaran->getClientOriginalExtension();
        $path = $this->bukti_pembayaran->move(public_path('uploads/bukti_pembayaran'), $fileName);

        $getBukti = BuktiPembayaran::create([
            'path' => $path,
            'status' => 0,
        ])->id;

        PesertaInvisday::where('user_id', Auth::user()->id)->update([
            'pembayaran_id' => $getBukti,
        ]);

        session()->flash('message', 'Bukti pembayaran berhasil disimpan!');
    }

    public function render()
    {
        $peserta = PesertaInvisday::where('user_id', Auth::user()->id)->first();
        $kuota_invisday = KuotaInvisday::where(['status' => 'aktif', "tipe" => "umum"])->get();
        $kode_unik = KodeUndangan::where("user_id", Auth::user()->id)->first();
        $data = [
            'peserta' => $peserta,
            'kuota_invisday' => $kuota_invisday,
            'kode_unik' => $kode_unik,
        ];
        
        return view('livewire.dashboard.event.inshow.invisday.invisday-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
