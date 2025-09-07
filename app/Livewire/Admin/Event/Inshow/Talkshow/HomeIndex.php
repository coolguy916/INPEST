<?php
namespace App\Livewire\Admin\Event\Inshow\Talkshow;
use App\Models\Event\Inshow\talkshow\kuotaTalkshow;
use App\Models\Event\Inshow\talkshow\pesertaTalkshow;
use App\Models\Event\Inshow\talkshow\kodeUndanganTalkshow;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use App\Exports\InvisdayExport;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;


class HomeIndex extends Component
{
    use WithPagination;
    use LivewireAlert;
    
    public $filter;
    public $name;
    public $user_id;
    public $nomor_wa;
    public $asal_instansi;
    public $link_gd;
    public $peserta_nama;
    public $peserta_wa;
    public $peserta_asal_instansi;
    public $peserta_link_gd;
    public $peserta_status;
    public $peserta_bundle_tier;
    public $bukti_pembayaran;
    private $kuota_talkshow;
    public $sortDirection = 'asc';
    public $perPage       = 100;
    
    private function increment_kuota($status, $uniqID)
    {
        if ($status) {
            $kuota = kuotaTalkshow::find($uniqID);
            if ($kuota) {
                $kuota->increment('kuota');
            } else {
                throw new \Exception('Kuota ID tidak ditemukan.(increment function)');
            }
        }
    }


    public function delete($id)
    {
        // if ($invitation) {
        //     $this->peserta = pesertaTalkshow::find($id);
        //     $this->peserta->delete();
        // } else {
        //     $this->peserta = pesertaTalkshow::find($id);
        //     $this->peserta->delete();
        // }
        try {
            $peserta = pesertaTalkshow::find($id);
            if (!$peserta) {
                throw new \Exception('Peserta tidak ditemukan.');
            }
            $kuotaID = $peserta->kuota_id;
            $peserta->delete();
            $this->increment_kuota(true, $kuotaID);
            session()->flash('status', 'Peserta berhasil dihapus dan kuota dikembalikan.');
        } catch (\Throwable $exception) {
            session()->flash('status', 'Terjadi Kesalahan: ' . $exception->getMessage());
        }
        
    }

    public function view($id)
    {
        
        $peserta = pesertaTalkshow::where('id', $id)->first();

        $this->peserta_nama = $peserta->name;
        $this->peserta_wa = $peserta->nomor_wa;
        $this->peserta_asal_instansi = $peserta->asal_instansi;
        $this->peserta_link_gd = $peserta->link_gd;
        $this->peserta_status = $peserta->status;
        $this->peserta_bundle_tier = $peserta->bundle_tier;

        if ($peserta->pembayaran_id != null) {
            $this->bukti_pembayaran = '/' . $peserta->pembayaran->path;
        } else {
            $this->bukti_pembayaran = 'Belum Upload';
        }

        $this->dispatch('show-view-modal');
    }

    public function hideViewStudentModal()
    {

        $this->ketua = null;
        $this->anggota1 = null;
        $this->no_whatsapp = null;

        // Tutup modal
        $this->dispatch('hidden.bs.modal');
    }

    public function updateOrder($orderType)
    {
        $this->sortDirection = strtolower($orderType);
    }

    public function resetFilter()
    {
        $this->filter = '';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }
    
   public function statusCheck($id)
{
    $peserta = pesertaTalkshow::find($id);

    if ($peserta) {
        // Toggle status_hadir
        $peserta->status_hadir = !$peserta->status_hadir;
        $peserta->save();

        $statusMessage = $peserta->status_hadir ? 'ditandai sebagai Hadir.' : 'ditandai sebagai Belum Hadir.';
        session()->flash('status', "Peserta '{$peserta->name}' berhasil {$statusMessage}");
    } else {
        session()->flash('error', 'Data peserta tidak ditemukan!');
    }
}

    public function export()
    {
        // return Excel::download(new pesertaTalkshow, 'pesertaTalkshow.xlsx');
        return (new pesertaTalkshow)->download('pesertaTalkshow.xlsx');
    }
    public function render()
    {
        $pesertas = pesertaTalkshow::query()->when($this->filter, function ($query) {
            $query->whereRaw('LOWER(nama_tim) LIKE ?', ['%' . strtolower($this->filter) . '%']);
        })->orderBy('id', $this->sortDirection)
            ->paginate($this->perPage)
            ->through(function ($item) {
                $item->formatted_date = Carbon::parse($item->created_at)->format('d-m-Y H:i');
                $user = User::find($item->user_id);
                $item->email = $user ? $user->email : 'Email not found';
                return $item;
            });

        $data = [
            'data_peserta' => $pesertas,
        ];

        return view('livewire.admin.event.inshow.talkshow.home-index', $data)->extends('layouts.dashboard.app')->section('content');
    }

}
