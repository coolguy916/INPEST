<?php

namespace App\Livewire\Admin\Event\Income\Inspection;

use App\Models\Event\Income\PesertaInspection;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use App\Exports\InvisdayExport;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class HomeIndex extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $filter, $peserta, $ketua, $anggota1, $no_whatsapp, $judul_karya, $subtema, $file_abstrak, $surat_komitmen, $link_drive,$bukti_pembayaran, $emailPeserta, $file_fullpaper, $file_pembayaran;
    public $sortDirection = 'asc';
    public $perPage       = 100;

    public function delete($id)
    {
        $this->peserta = PesertaInspection::find($id);
        $this->peserta->delete();
    }


    public function view($id)
    {
        $peserta = PesertaInspection::where('id', $id)->first();
        $nama_lengkap = explode(',', json_decode($peserta->nama_lengkap));
        $peserta_wa = json_decode($peserta->peserta_wa);
        $emailPeserta = $peserta->user->email;

        $this->ketua = $nama_lengkap[0];
        $this->anggota1 = $nama_lengkap[1]??'tidak ada';
        $this->no_whatsapp = $peserta_wa;
        $this->judul_karya = $peserta->judul;
        $this->subtema = $peserta->subtema;
        $this->link_drive = $peserta->link_drive;
        $this->emailPeserta = $peserta->email;
        if($peserta->file_id != null) {
            $this->file_abstrak = '/' . $peserta->file->file_abstrak;
            $this->surat_komitmen = '/' . $peserta->file->surat_komitmen;
            $this->file_fullpaper = '/' . $peserta->file->full_paper;
            $this->file_pembayaran = '/' . $peserta->file->pembayaran;
        }else {
            $this->file_abstrak = 'Belum Upload';
            $this->surat_komitmen = 'Belum Upload';
            $this->file_fullpaper = 'Belum Upload';
            $this->file_pembayaran = 'Belum Upload';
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

    public function export()
    {
        return (new InvisdayExport)->download('pesertaInvisday.xlsx');
    }

    public function render()
    {
        $peserta = PesertaInspection::query()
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

        return view('livewire.admin.event.income.inspection.home-index', $data)
            ->extends('layouts.dashboard.app')->section('content');
    }
}
