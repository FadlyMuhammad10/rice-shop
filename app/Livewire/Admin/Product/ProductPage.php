<?php

namespace App\Livewire\Admin\Product;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class ProductPage extends Page
{
    use WithPagination, WithoutUrlPagination;

    public function create():void
    {
        $this->redirect(route('cms.product.create'));
    }

    public function edit($id):void
    {
        $this->redirect(route('cms.product.edit', $id));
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
                'products' => Product::with(['productStocks','product_unit'])->paginate(10)
        ]);
    }
}
