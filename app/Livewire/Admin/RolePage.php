<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\Role;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class RolePage extends Page
{
    use WithPagination, WithoutUrlPagination;
    public bool $showModal = false;

    public string $role_name = '';

    protected function rules(): array
    {
        return [
            'role_name' => 'required|min:1',
        ];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
    }

    public function save(): void
    {
        $this->validate();

        Role::create([
            'role_name' => $this->role_name
        ]);

        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->reset([
            'role_name',
        ]);
    }

    public function render()
    {
        return $this->cmsView('livewire.admin.role.role-page',
            [
                'roles' => Role::paginate(5)
        ]);
    }
}
