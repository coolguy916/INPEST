<?php

namespace App\Livewire\Dashboard\Event\Inshow\Talkshow;
use App\Models\event\inshow\talkshow\kodeUndanganTalkshow;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Models\BuktiPembayaran;
use App\Models\Event\Inshow\talkshow\pesertaTalkshow;
use App\Models\Event\Inshow\talkshow\kuotaTalkshow;
// use App\Models\Event\Inshow\talkshow\kodeUndanganTalkshow;
use App\Models\KodeUndangan;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;



class TalkshowIndex extends Component
{
    use WithFileUploads;
    public $name;
    public $user_id;
    public $nomor_wa;
    public $asal_instansi;
    public $link_gd;
    public $bukti_pembayaran;
    public $bundle_tier;
    public $kuota_talkshow_umum;
    private $kuota_talkshow;

   private function imgPath($prefix, $path, $file)
    {
        $imgPrefix = $prefix . time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($path, $imgPrefix, 'public');
    }

    private function update_kuota($status, $uniqID)
    {
        if ($status) {
            $kuota = kuotaTalkshow::find($uniqID);
            if ($kuota && $kuota->kuota > 0) {
                $kuota->decrement('kuota');
            } else {
                dd($uniqID);
                throw new \Exception('Kuota habis atau invalid.(function)');
            }
        }
    }
    
    public function selectTicket($tier)
{
    $this->bundle_tier = $tier;
}

    public function store_umum()
    {
        // $validatedData = $this->validate([
        //     'name' => 'required|string|max:255',
        //     'user_id' => 'required|integer|exists:users,id',
        //     'nomor_wa' => 'required|string|max:15',
        //     'asal_instansi' => 'required|string|max:255',
        //     'link_gd' => 'nullable|url|max:2048',
        //     'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        // ]);

        $this->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,png,jpeg,pdf|max:5120', // Maksimal ukuran gambar 5MB
        ]);
        

        try {
            $buktiPath = $this->imgPath("BUKTI_PEMBAYARAN_TALKSHOW_", "uploads\bukti_pembayaran", $this->bukti_pembayaran);
            $buktiPembayaran = BuktiPembayaran::create([
                'path' => $buktiPath,
                'status' => 0,
            ]);
            
            $kuotaID = kuotaTalkshow::where('tipe', $this->bundle_tier)->value('id');
            if (!$kuotaID) {
                throw new \Exception('Kuota tidak ditemukan untuk tier yang dipilih.');
            }

            $postData = pesertaTalkshow::create([
                'name' => $this->name,
                'user_id' => Auth::user()->id,
                'kuota_id' => $kuotaID,
                // 'kuota_id' => 1,
                'bundle_tier' => $this->bundle_tier,
                'pembayaran_id' => $buktiPembayaran->id,
                'nomor_wa' => $this->nomor_wa,
                'asal_instansi' => $this->asal_instansi,
                'link_gd' => $this->link_gd,
                'status_hadir' => false
            ]);
            $this->update_kuota(true, $kuotaID);
            
            session()->flash('status', 'Pendaftaran berhasil.');
            return redirect()->back();

        } catch (\Throwable $exception) {
            // Log the error and flash error message
            // dd($exception, public_path(path: 'uploads/bukti_pembayaran'));
            insert_errorlog('Store Peserta Undangan INVISDAY', $exception->getMessage());
            session()->flash('status', 'Terjadi Kesalahan!');
            return redirect()->back()->withInput();

        }
    }

    public function store_undangan()
    {
        //no kepastian :(
    }



    public function render()
    {
        try {
            $peserta = pesertaTalkshow::where('user_id', Auth::user()->id)->first();
            $dataKuota = kuotaTalkshow::where('status', 'aktif')->pluck('kuota', 'tipe')->toArray(); // ['bronze' => 300, 'silver' => 230, 'gold' => 70]
            $kodeUnik = KodeUndangan::where("user_id", Auth::user()->id)->first();
            return view('livewire.dashboard.event.inshow.Talkshow.talkShow-index', [
                'peserta' => $peserta,
                'kuotaTalkshow' => $dataKuota,
                'kodeUnik' => $kodeUnik,
            ])->extends('layouts.dashboard.app')->section('content');
        } catch (\Throwable $th) {
            return view('livewire.comingsoon.coming-soon-index')->extends('layouts.comingsoon.app')->section('content');
        }
    }
}
