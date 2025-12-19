<?php

namespace App\Livewire\Admin;

use Livewire\Component;

use App\Livewire\Admin\Page;

class Dashboard extends Page
{
    public int $totalProducts = 0;

    public function mount()
    {
        $this->totalProducts = 10;
    }

    public function render()
    {
        return $this->cmsView('livewire.admin.dashboard');
    }
}
