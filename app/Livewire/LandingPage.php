<?php

namespace App\Livewire;

use App\Models\Lead;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.guest')]
class LandingPage extends Component
{
    public string $company_name = '';
    public string $contact_name = '';
    public string $email = '';
    public string $phone = '';
    public string $company_size = 'kecil';

    public bool $submitted = false;

    protected function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:150'],
            'contact_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company_size' => ['required', 'in:kecil,menengah,besar'],
        ];
    }

    public function daftar(): void
    {
        $validated = $this->validate();

        Lead::create($validated);

        $this->reset(['company_name', 'contact_name', 'email', 'phone']);
        $this->company_size = 'kecil';
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.landing-page');
    }
}
