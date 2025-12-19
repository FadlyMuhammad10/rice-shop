<div class="space-y-8">
    <div class="mb-8">
        <button wire:click="back" class="mb-4 gap-2 flex">
            <x-heroicon-o-arrow-left class="w-5 h-5" />
            Kembali
        </button>
        <h1 class="text-3xl font-bold tracking-tight text-balance">Buat Mutasi Stock</h1>
        <p class="mt-2 text-muted-foreground">Catat pergerakan stock atau lakukan adjustment</p>
    </div>

    <form wire:submit.prevent="store" class="space-y-6">
        <div class="card p-6 border border-gray-200 shadow rounded-xl">
            <h2 class="mb-4 text-lg font-semibold">Detail Mutasi</h2>
            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-2 col-span-2">
                    <label for="product_id" class="block text-sm font-medium text-gray-700">Produk <span
                            class="text-red-500">*</span></label>
                    <select wire:model.live="product_id" class="w-full px-4 py-2 border border-gray-300 rounded-md ">
                        <option selected value="">Pilih Produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="real_stock" class="block text-sm font-medium text-gray-700">Stock Real<span
                            class="text-red-500">*</span></label>
                    <input type="text" wire:model="real_stock" id="real_stock"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md" />
                    @error('real_stock')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="stock_now" class="block text-sm font-medium text-gray-700">Stock Sistem</label>
                    <input type="text" value="{{ $stock_now }}" readonly
                        class="w-full px-4 py-2 border border-gray-300 rounded-md bg-gray-100" />
                    @error('stock_now')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2 col-span-2">
                    <label for="note" class="block text-sm font-medium text-gray-700">Catatan</label>
                    <textarea wire:model="note" id="note" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md"></textarea>
                    @error('note')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4 w-full">
            <button type="button" wire:click="back"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-transparent border border-gray-300 rounded-md hover:bg-gray-100">
                Kembali
            </button>

            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary rounded flex gap-2">
                <x-heroicon-o-plus class="w-5 h-5" />
                Simpan Mutasi
            </button>
        </div>
    </form>
</div>
