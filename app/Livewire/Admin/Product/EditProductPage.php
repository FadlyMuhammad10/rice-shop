<?php

namespace App\Livewire\Admin\Product;

use Livewire\Component;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use App\Livewire\Admin\Page;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class EditProductPage extends Page
{
    use WithFileUploads;

    public int $id;
    public $categories,$units,$image;
    public array $tiers = [];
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
    public ?string $imagePath = null;

    public function mount(int $id):void 
    {
        $this->id = $id;
        $this->categories = ProductCategory::all();
        $this->units = ProductUnit::all();

        $product = Product::with(['tier_prices' => function ($q) {
            $q->orderBy('min_qty');
        }])->findOrFail($id);
        $this->name = $product->name;
        $this->code = $product->code;
        $this->category_id = $product->product_category_id;
        $this->unit_id = $product->product_unit_id;
        $this->capital_price = $product->capital_price;
        $this->base_price = $product->base_price;
        $this->min_stock = $product->min_stock;
        $this->description = $product->desc;
        $this->is_sale = $product->is_sale;
        $this->allow_negative_stock = $product->allow_negative_stock;
        $this->imagePath = $product->image;

        $this->tiers = [];

        foreach ($product->tier_prices as $index => $tier) {
            $this->tiers[] = [
                'min' => $tier->min_qty,
                'max' => $tier->max_qty,   // boleh null
                'price' => $tier->price,
            ];
        }

        // 🔒 pastikan tier terakhir unlimited
        if (count($this->tiers) > 0) {
            $lastIndex = count($this->tiers) - 1;
            $this->tiers[$lastIndex]['max'] = null;
        }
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

    public function store(): void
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
            $product = Product::findOrFail($this->id);
            $product->name = $this->name;
            $product->code = $this->code;
            $product->product_category_id = $this->category_id;
            $product->product_unit_id = $this->unit_id;
            $product->capital_price = $this->capital_price;
            $product->base_price = $this->base_price;
            $product->min_stock = $this->min_stock;
            $product->desc = $this->description;
            $product->is_sale = $this->is_sale;
            $product->allow_negative_stock = $this->allow_negative_stock;
            $product->save();

            $product->tier_prices()->delete();

            foreach ($this->tiers as $tier) {
                $product->tier_prices()->create([
                    'min_qty' => $tier['min'],
                    'max_qty' => $tier['max'],
                    'price'   => $tier['price'],
                ]);
            }               

            if ($this->image) {
                // upload baru
                $newImagePath = $this->image->store('products', 'public');

                // hapus gambar lama jika ada
                if ($this->imagePath && Storage::disk('public')->exists($this->imagePath)) {
                    Storage::disk('public')->delete($this->imagePath);
                }

                $product->image = $newImagePath;
                $product->save();
            }
            elseif ($this->imagePath === null) {
                // user menghapus gambar lama tanpa upload baru
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }

                $product->image = null;
                $product->save();
            }


            DB::commit();
            $this->redirect(route('cms.product'));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);
        }
    }

    public function removeImage(): void
    {
        $this->reset('image');
        $this->imagePath = null;
    }

    public function removeExistingImage(): void
    {
        $this->imagePath = null;
    }



    public function back():void 
    {
            $this->redirect(route('cms.product'));
    }
    public function render()
    {
        return $this->cmsView('livewire.admin.product.edit-product-page');
    }
}
