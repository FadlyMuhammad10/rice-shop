<?php

namespace App\Livewire\Admin\Product;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Attributes\Url;

class ProductPage extends Page
{
    use WithPagination, WithoutUrlPagination;
    public $search = '';

    public function create():void
    {
        $this->redirect(route('cms.product.create'));
    }

    public function edit($id):void
    {
        $this->redirect(route('cms.product.edit', $id));
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        Product::where('id', $id)->delete();
        // kalau page sekarang kosong, balik ke page sebelumnya
        $this->resetPage();
    }

    public function render()
    {
        return $this->cmsView('livewire.admin.product.product-page',
            [
                'products' => Product::when($this->search, function ($q) {
                    $q->where(function ($sub) {
                        $sub->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('code', 'like', '%'.$this->search.'%');
                    });
                })->with(['productStocks','product_unit'])->paginate(10)
        ]);
    }
}
