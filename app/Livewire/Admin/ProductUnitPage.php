<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\ProductUnit;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class ProductUnitPage extends Page
{
    use WithPagination, WithoutUrlPagination;

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $symbol = '';

    protected function rules(): array
    {
        return [
            'name' => 'required',
            'symbol'=>'nullable',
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

        ProductUnit::updateOrCreate(
            ['id' => $this->editingId],
            ['name' => $this->name, 'symbol' => $this->symbol],
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $unit = ProductUnit::findOrFail($id);

        $this->editingId = $id;
        $this->name = $unit->name;
        $this->symbol = $unit->symbol;
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        ProductUnit::where('id', $id)->delete();
    }

    public function resetForm(): void
    {
        $this->reset([
            'name',
            'symbol',
            'editingId'
        ]);
    }
    public function render()
    {
        return $this->cmsView('livewire.admin.productUnit.product-unit-page',
            [
                'units' => ProductUnit::paginate(10)
        ]);
    }
}
