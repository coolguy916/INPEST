<?php

namespace App\Livewire\Admin\Event\Income\Inskill;

use Carbon\Carbon;
use Livewire\Component;
use App\Exports\InvisdayExport;
use App\Models\Event\Income\PesertaInskill;

class HomeIndex extends Component
{
    public $filter, $peserta, $ketua, $anggota1, $no_ketua, $no_anggota, $file_ppt, $bukti_pembayaran, $subtema, $surat_komitmen, $link_drive;
    public $sortDirection = 'asc';
    public $perPage       = 100;

    protected $listeners = [
        'confirmDelete',
    ];

    public function delete($id)
    {
        $this->peserta = PesertaInskill::find($id);
        $this->peserta->delete();
    }

    public function view($id)
    {
        $peserta = PesertaInskill::where('id', $id)->first();
        $nama_lengkap = explode(',', json_decode($peserta->nama_lengkap));
        $peserta_wa = explode(',', json_decode($peserta->peserta_wa));

        $this->ketua = $nama_lengkap[0];
        $this->anggota1 = $nama_lengkap[1]??'tidak ada';
        $this->no_ketua = $peserta_wa[0];
        $this->no_anggota = $peserta_wa[1]??'tidak ada';
        $this->subtema = $peserta->subtema;
        $this->link_drive = $peserta->link_drive;
        if($peserta->file_id != null) {
            $this->file_ppt =  '/' . $peserta->file->ppt_inovasi;
            $this->surat_komitmen = '/' . $peserta->file->surat_komitmen;
        }else {
            $this->file_ppt =  'Belum Upload';
            $this->surat_komitmen = 'Belum Upload';
        }
        if($peserta->pembayaran_id != null) {
            $this->bukti_pembayaran = '/' . $peserta->pembayaran->path;
        }else {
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

    public function confirmDelete()
    {
        try {

            $this->peserta->delete();
            return $this->alert('success', 'Akun berhasil dihapus');
        } catch (\Exception $exception) {
            insert_errorlog('Delete Admin Account', $exception->getMessage());
            return $this->alert('error', 'Terjadi Kesalahan');
        }
    }

    public function updateOrder($orderType)
    {
        $this->sortDirection = strtolower($orderType);
    }

    public function resetFilter()
    {
        $this->filter = '';
        $this->sortDirection = 'asc';
    }

    public function export()
    {
        return (new InvisdayExport)->download('pesertaInvisday.xlsx');
    }

    public function render()
    {
        $peserta = PesertaInskill::query()
        ->when($this->filter, function ($query) {
            $query->whereRaw('LOWER(nama_tim) LIKE ?', ['%' . strtolower($this->filter) . '%']);
        })
        ->orderBy('id', $this->sortDirection)
        ->paginate($this->perPage)
        ->through(function ($item) {
            $item->formatted_date = Carbon::parse($item->created_at)->format('d-m-Y H:i');
            return $item;
        });

        $data = [
            'data_peserta' => $peserta
        ];

        return view('livewire.admin.event.income.inskill.home-index', $data)
        ->extends('layouts.dashboard.app')->section('content');
    }
}
