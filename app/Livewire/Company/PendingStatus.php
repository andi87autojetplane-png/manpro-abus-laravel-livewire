<?php

namespace App\Livewire\Company;

use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class PendingStatus extends Component
{
    public Company $company;

    public $bentuk_badan_usaha, $nama_resmi, $nama_komersial, $nib, $npwp;
    public $alamat_lengkap, $nomor_telepon, $email_perusahaan;

    public function mount()
    {
        $user = Auth::user();

        if (!$user->company_id) {
            abort(403);
        }

        $this->company = $user->company;

        if ($this->company->status === 'approved') {
            $this->redirect(route('dashboard'), navigate: true);
            return;
        }

        $this->bentuk_badan_usaha = $this->company->bentuk_badan_usaha;
        $this->nama_resmi = $this->company->nama_resmi;
        $this->nama_komersial = $this->company->nama_komersial;
        $this->nib = $this->company->nib;
        $this->npwp = $this->company->npwp;
        $this->alamat_lengkap = $this->company->alamat_lengkap;
        $this->nomor_telepon = $this->company->nomor_telepon;
        $this->email_perusahaan = $this->company->email_perusahaan;
    }

    protected function rules()
    {
        return [
            'bentuk_badan_usaha' => 'required|string|max:50',
            'nama_resmi' => 'required|string|max:150',
            'nib' => 'nullable|string|max:50|unique:companies,nib,' . $this->company->id,
            'npwp' => 'nullable|string|max:50|unique:companies,npwp,' . $this->company->id,
            'alamat_lengkap' => 'required|string',
            'email_perusahaan' => 'required|email|max:100',
            'nomor_telepon' => 'required|string|max:50',
        ];
    }

    public function updateCompany()
    {
        $this->validate();

        $this->company->update([
            'bentuk_badan_usaha' => $this->bentuk_badan_usaha,
            'nama_resmi' => $this->nama_resmi,
            'nama_komersial' => $this->nama_komersial,
            'nib' => $this->nib,
            'npwp' => $this->npwp,
            'alamat_lengkap' => $this->alamat_lengkap,
            'nomor_telepon' => $this->nomor_telepon,
            'email_perusahaan' => $this->email_perusahaan,
            // Jika sebelumnya ditolak dan diedit ulang, ajukan kembali
            'status' => $this->company->status === 'rejected' ? 'pending' : $this->company->status,
            'rejection_reason' => $this->company->status === 'rejected' ? null : $this->company->rejection_reason,
        ]);

        $this->company->refresh();
        session()->flash('success', 'Data perusahaan berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.company.pending-status');
    }
}