<?php

namespace App\Livewire\Admin\Product;

use Livewire\Component;
use App\Livewire\Admin\Page;
use App\Models\Product;
use App\Models\ProductTierPrice;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use App\Models\ProductStock;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CreateProductPage extends Page
{
    use WithFileUploads;
    public $categories;
    public $units;
    public $code = '';
    public $name = '';
    public int $category_id;
    public int $unit_id;
    public int $capital_price = 0;
    public int $base_price = 0;
    public int $min_stock = 0;
    public ?string $description = '';
    public ?bool $is_sale = false;
    public ?bool $allow_negative_stock = false;
    public $image;
    public array $tiers = [];


    public function mount():void 
    {
        $this->code = Product::generateCode();
        $this->categories = ProductCategory::all();
        $this->units = ProductUnit::all();
    }

    public function back():void 
    {
            $this->redirect(route('cms.product'));
    }

    public function removeImage()
    {
        $this->reset('image');
    }

    public function addTier():void 
    {
        // Tier pertama
        if (count($this->tiers) === 0) {
            $this->tiers[] = [
                'min' => 1,
                'max' => null,                 // unlimited
                'price' => $this->base_price,  // default dari harga utama
            ];
            return;
        }

        $lastIndex = count($this->tiers) - 1;
        $last = $this->tiers[$lastIndex];

        //Kalau tier terakhir sudah unlimited, stop
        if ($last['max'] === null) {
            return;
        }

        // Ubah tier sebelumnya supaya tidak unlimited
        // (misal user mau bikin tier baru)
        // kamu bisa atur default range di sini
        $this->tiers[$lastIndex]['max'] = $last['max'];

        $this->tiers[] = [
            'min' => $last['max'] + 1,
            'max' => null,                   // tier baru jadi unlimited
            'price' => null,
        ];
    }

    public function removeTier(int $index): void
    {
        // Pastikan index valid
        if (!isset($this->tiers[$index])) {
            return;
        }

        // Hanya boleh hapus tier terakhir
        if ($index !== count($this->tiers) - 1) {
            return;
        }

        // Hapus tier terakhir
        array_pop($this->tiers);

        // Kalau masih ada tier, jadikan tier terakhir unlimited
        if (count($this->tiers) > 0) {
            $lastIndex = count($this->tiers) - 1;
            $this->tiers[$lastIndex]['max'] = null;
        }
    }

    public function store():void
    {
        $rules = [
            'code' => 'required',
            'name' => 'required',
            'category_id' => 'required',
            'unit_id' => 'required',
            'capital_price' => 'required|integer|min:0',
            'base_price' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable',
            'is_sale' => 'nullable',
            'allow_negative_stock' => 'nullable',
            'image' => 'nullable|image|max:1024',
        ];

        if (count($this->tiers) > 0) {
            $rules['tiers.*.min'] = 'required|integer|min:1';
            $rules['tiers.*.max'] = 'nullable|integer|gt:tiers.*.min';
            $rules['tiers.*.price'] = 'required|numeric|min:0';
        }

        $this->validate($rules);

        DB::beginTransaction();
        try {
            $imagePath = null;

            if ($this->image) {
                $imagePath = $this->image->store('products', 'public');
            }

            $product = Product::create([
                'code' => $this->code,
                'name' => $this->name,
                'product_category_id' => $this->category_id,
                'product_unit_id' => $this->unit_id,
                'capital_price' => $this->capital_price,
                'base_price' => $this->base_price,
                'min_stock' => $this->min_stock,
                'desc' => $this->description ?? '',
                'is_sale' => $this->is_sale,
                'allow_negative_stock' => $this->allow_negative_stock,
                'image' => $imagePath,
            ]);

            
            if (count($this->tiers) > 0) {
                foreach ($this->tiers as $tier) {
                    $product->tier_prices()->create([
                        'min_qty' => $tier['min'],
                        'max_qty' => $tier['max'],
                        'price'   => $tier['price'],
                    ]);
                }
            }

            // default stock 0
            ProductStock::create([
                'product_id' => $product->id,
                'stock_now' => 0
            ]);

            DB::commit();
            
            $this->redirect(route('cms.product'));

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    

    public function render()
    {
        return $this->cmsView('livewire.admin.product.create');
    }
}
