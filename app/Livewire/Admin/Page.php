<?php

namespace App\Livewire\Admin;

use Livewire\Component;

abstract class Page extends Component
{

    protected function cmsView(string $view, array $data = [])
    {
        return view($view, $data)
            ->layout('components.layouts.cms');
    }
}
