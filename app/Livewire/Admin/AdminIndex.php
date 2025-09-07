<?php

namespace App\Livewire\Admin;

use App\Models\Event\Inshow\PesertaInvisday;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use App\Exports\InvisdayExport;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class AdminIndex extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $peserta;
    public $filterInvisday;
    public $sortDirection = 'asc';
    public $perPage         = 10;

    protected $listeners = [
        'confirmDelete',
    ];

    public function delete($id)
    {
        $this->confirm('Apakah anda yakin menghapus akun ini?', [
            'onConfirmed' => 'confirmDelete',
        ]);
        $this->peserta            = PesertaInvisday::find($id);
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
        $this->filterInvisday = '';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public function export(){
        return (new InvisdayExport)->download('pesertaInvisday.xlsx');
    }

    public function render()
    {
        $Invisday = PesertaInvisday::query()
            ->when($this->filterInvisday, function ($query) {
                $query->whereRaw('LOWER(nama_lengkap) LIKE ?', ['%' . strtolower($this->filterInvisday) . '%']);
            })
            ->orderBy('id', $this->sortDirection)
            ->paginate($this->perPage)
            ->through(function ($item) {
                $item->formatted_date = Carbon::parse($item->created_at)->format('d-m-Y H:i');
                return $item;
            });
            $data['Invisday'] = $Invisday;

        return view('livewire.admin.admin-index', $data)
            ->extends('layouts.dashboard.app')->section('content');
    }
}
