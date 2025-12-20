<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class UserPage extends Page
{
    use WithFileUploads, WithPagination, WithoutUrlPagination;
    public string $mode = 'index';
    public int $editingId;
    
    public string $name;
    public string $username;
    public string $email;
    public string $role_id;
    public $avatar;
    public $search = '';

    public function index(): void
    {
        $this->resetForm();
        $this->mode = 'index';
    }
    public function create(): void
    {
        $this->resetForm();
        $this->mode = 'create';
    }

    public function store(): void
    {
        // validasi
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role_id' => 'required',
            'username'=>'nullable',
            'avatar' => 'nullable|image|max:1024',
        ]);

        $avatarPath = null;

        if ($this->avatar) {
            $avatarPath = $this->avatar->store('avatars', 'public');
        }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->role_id,
            'password' => bcrypt('12345'),
            'username'=>$this->username,
            'avatar' => $avatarPath
        ]);

        $this->index();
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role_id = $user->role_id;
        $this->username = $user->username ?? '';
        $this->mode = 'edit';
    }

    public function update(): void
    {
        $user = User::findOrFail($this->editingId);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->role_id,
            'username'=>$this->username
        ]);
        $this->index();
    }
    
    public function delete(int $id): void
    {
        User::where('id', $id)->delete();

        // kalau page sekarang kosong, balik ke page sebelumnya
        $this->resetPage();
    }


    public function resetForm(): void
    {
        $this->reset([
            'name',
            'email',
            'role_id',
            'username',
            'avatar',
            'editingId'
        ]);
    }

    public function render()
    {
        return $this->cmsView('livewire.admin.user.user-page',
            [
                'users' => User::when($this->search, function ($q) {
                    $q->where(function ($sub) {
                        $sub->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('email', 'like', '%'.$this->search.'%')->orWhere('username', 'like', '%'.$this->search.'%');
                    });
                })->with('role')->paginate(10),
                'roles' => Role::all()
        ]);
    }
}
