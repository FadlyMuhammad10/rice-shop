<?php

namespace App\Livewire\Admin\StockAdjusment;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\Product;
use App\Models\StockMutation;
use App\Models\ProductStock;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CreatePage extends Page
{
    public $products;
    public $product_id;
    public $real_stock;
    public $stock_now = 0;
    public ?string $note = null;

    public function mount():void 
    {
        $this->products = Product::with(['productStocks'])->get(); 
    }

    public function updatedProductId($value): void
    {
        if (!$value) {
            $this->stock_now = 0;
            return;
        }

        $product = $this->products->firstWhere('id', $value);

        // contoh: ambil total stock
        $this->stock_now = number_format($product?->productStocks->stock_now, 0, ',', '.') ?? 0;
    }

    public function store():void 
    {
        $this->validate([
            'product_id' => 'required',
            'real_stock' => 'required',
            'note' => 'nullable',
        ]);

        DB::beginTransaction();

                try {
                    $productStock = ProductStock::where('product_id', $this->product_id)->first();
                    $oldStock = $productStock->stock_now ?? 0;
                    $newStock = $this->real_stock;
                    $history_date = now()->format('Y-m-d H:i:s');

                    StockMutation::create([
                        'product_id' => $this->product_id,
                        'type' => StockMutation::TYPE_ADJUSTMENT,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'difference' => $newStock - $oldStock,
                        'history_date' => $history_date,
                        'note' => $this->note ?? null,
                    ]);

                    $productStock->update([
                        'stock_now' => $newStock,
                    ]);

                    DB::commit();
                    
                }catch (\Exception $e) {
                    DB::rollBack();
                    throw $e;
                }

                $this->redirect(route('cms.stockAdjusment'));

    }

    public function back():void 
    {
            $this->redirect(route('cms.stockAdjusment'));
    }
    public function render()
    {
        return $this->cmsView('livewire.admin.stockAdjusment.create-page');
    }
}
