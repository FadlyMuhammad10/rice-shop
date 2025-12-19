<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\ProductCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class ProductCategoryPage extends Page
{
    use AuthorizesRequests;
    use WithPagination;
    use WithoutUrlPagination;
    public bool $showModal = false;
    public ?int $editingId = null;

    public string $category_name = '';

    protected $paginationTheme = 'tailwind';

    protected function rules(): array
    {
        return [
            'category_name' => 'required|min:3',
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

        ProductCategory::updateOrCreate(
            ['id' => $this->editingId],
            ['category_name' => $this->category_name, 'category_slug' => Str::slug($this->category_name)],
        );

        $this->showModal = false;
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $category = ProductCategory::findOrFail($id);

        $this->editingId = $id;
        $this->category_name = $category->category_name;
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        $category = ProductCategory::findOrFail($id);
        $this->authorize('delete', $category);
        $category->delete();
    }

    public function resetForm(): void
    {
        $this->reset([
            'category_name',
            'editingId'
        ]);
    }

    public function render()
    {
        return $this->cmsView('livewire.admin.productCategory.product-category',
            [
                'categories' => ProductCategory::paginate(10)
            ]);
    }
}
