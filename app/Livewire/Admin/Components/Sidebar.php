<?php

namespace App\Livewire\Admin\Components;

use Livewire\Component;

class Sidebar extends Component
{
    public $user;

    public function mount(): void
    {
        $this->user = auth()->user();
    }
    public function logout (): void
    {
        auth()->logout();
        session()->regenerate();
        request()->session()->regenerateToken();

        $this->redirect(route('cms.login'));
    }
    public function render()
    {
        return view('livewire.admin.components.sidebar');
    }
}
