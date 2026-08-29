<?php

namespace App\Livewire\Admin;

use App\Models\Company;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class CompanyApproval extends Component
{
    use WithPagination;

    public ?int $rejectReasonFor = null;
    public string $rejection_reason = '';

    public function approve($companyId)
    {
        $company = Company::findOrFail($companyId);
        $company->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
            'rejection_reason' => null,
        ]);
        session()->flash('success', "Perusahaan {$company->nama_resmi} disetujui.");
    }

    public function openRejectForm($companyId)
    {
        $this->rejectReasonFor = $companyId;
        $this->rejection_reason = '';
    }

    public function reject($companyId)
    {
        $this->validate(['rejection_reason' => 'required|string|max:255']);

        $company = Company::findOrFail($companyId);
        $company->update([
            'status' => 'rejected',
            'rejection_reason' => $this->rejection_reason,
        ]);

        $this->rejectReasonFor = null;
        session()->flash('success', "Perusahaan {$company->nama_resmi} ditolak.");
    }

    public function render()
    {
        return view('livewire.admin.company-approval', [
            'companies' => Company::whereIn('status', ['pending', 'rejected'])->latest()->paginate(10),
        ]);
    }
}