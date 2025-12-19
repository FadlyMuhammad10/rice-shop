<div class="space-y-8">
    <div class="mb-8">
        <button wire:click="back" class="mb-4 gap-2 flex">
            <x-heroicon-o-arrow-left class="w-5 h-5" />
            Kembali
        </button>
        <h1 class="text-3xl font-bold tracking-tight text-balance">Edit Produk</h1>
        <p class="mt-2 text-muted-foreground">Lengkapi informasi produk dan atur harga bertingkat</p>
    </div>

    <form wire:submit.prevent="store" class="space-y-6">
        {{-- Informasi Dasar --}}
        <div class="card p-6 border border-gray-200 shadow rounded-xl">
            <h2 class="mb-4 text-lg font-semibold">Informasi Dasar</h2>
            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Produk <span
                            class="text-red-500">*</span></label>
                    <input type="text" wire:model="name" id="name"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md" />
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="code" class="block text-sm font-medium text-gray-700">SKU <span
                            class="text-red-500">*</span></label>
                    <input type="text" wire:model="code" id="code"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md" readonly />
                    @error('code')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori <span
                            class="text-red-500">*</span></label>
                    <select wire:model="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-md ">
                        <option selected value="">Select a state...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="unit_id" class="block text-sm font-medium text-gray-700">Satuan <span
                            class="text-red-500">*</span></label>
                    <select wire:model="unit_id" class="w-full px-4 py-2 border border-gray-300 rounded-md ">
                        <option selected value="">Select a state...</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('unit_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2 col-span-2">
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="capital_price" class="block text-sm font-medium text-gray-700">HPP</label>
                            <input type="number" wire:model="capital_price" id="capital_price"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md" />
                            @error('capital_price')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="base_price" class="block text-sm font-medium text-gray-700">Base Price</label>
                            <input type="number" wire:model="base_price" id="base_price"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md" />
                            @error('base_price')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="min_stock" class="block text-sm font-medium text-gray-700">Minimum Stock</label>
                            <input type="number" wire:model="min_stock" id="min_stock"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md" />
                            @error('min_stock')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea wire:model="description" id="description" rows="4"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md"></textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="is_sale" class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 rounded-full
                   peer peer-checked:bg-primary
                   after:content-['']
                   after:absolute after:top-0.5 after:left-[2px]
                   after:bg-white after:border after:rounded-full
                   after:h-5 after:w-5 after:transition-all
                   peer-checked:after:translate-x-full">
                                </div>
                            </label>
                            <label class="text-sm font-medium text-gray-700">Produk Dijual</label>
                        </div>

                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="allow_negative_stock" class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 rounded-full
                   peer peer-checked:bg-primary
                   after:content-['']
                   after:absolute after:top-0.5 after:left-[2px]
                   after:bg-white after:border after:rounded-full
                   after:h-5 after:w-5 after:transition-all
                   peer-checked:after:translate-x-full">
                                </div>
                            </label>
                            <label class="text-sm font-medium text-gray-700">Stok Minus</label>
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">
                        Gambar Produk
                    </label>

                    <div class="relative rounded-lg border-2 border-dashed p-2">

                        {{-- PRIORITAS 1: gambar baru --}}
                        @if ($image)
                            <div class="relative">
                                <img src="{{ $image->temporaryUrl() }}" class="h-48 w-full object-cover rounded-md">

                                <button type="button" wire:click="removeImage"
                                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-2">
                                    <x-heroicon-o-x-mark class="w-5 h-5" />
                                </button>
                            </div>

                            {{-- PRIORITAS 2: gambar lama --}}
                        @elseif ($imagePath)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $imagePath) }}"
                                    class="h-48 w-full object-cover rounded-md">

                                <button type="button" wire:click="removeExistingImage"
                                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-2">
                                    <x-heroicon-o-x-mark class="w-5 h-5" />
                                </button>
                            </div>

                            {{-- PRIORITAS 3: kosong --}}
                        @else
                            <div class="p-8 text-center">
                                <p class="text-sm font-medium">Upload gambar</p>
                                <p class="text-xs text-gray-500">PNG, JPG, JPEG</p>

                                <input type="file" wire:model="image" accept="image/*"
                                    class="absolute inset-0 opacity-0 cursor-pointer" />
                            </div>
                        @endif
                    </div>

                    <div wire:loading wire:target="image" class="text-sm text-gray-500">
                        Uploading...
                    </div>

                    @error('image')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- tier price --}}
        <div class="card p-6 border border-gray-200 shadow rounded-xl">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Harga Bertingkat</h2>
                    <p class="text-sm text-muted-foreground">Atur harga berdasarkan kuantitas pembelian</p>
                </div>
                <button wire:click="addTier"
                    class="px-4 py-2 text-sm font-medium text-gray-700 gap-2 bg-transparent border border-gray-300 flex rounded-md hover:bg-gray-100">
                    <x-heroicon-o-plus class="w-5 h-5" />
                    Tambah Tingkat
                </button>
            </div>
            <div class="space-y-3">
                @forelse ($tiers as $i => $tier)
                    <div class="grid grid-cols-[1fr_1fr_1fr_40px] gap-3 items-center">
                        {{-- Min --}}
                        <input type="number" wire:model="tiers.{{ $i }}.min" placeholder="Min"
                            class="w-full border rounded-md px-3 py-2" />

                        {{-- Max --}}
                        <input type="number" wire:model="tiers.{{ $i }}.max" placeholder="∞"
                            class="w-full border rounded-md px-3 py-2" />

                        {{-- Harga --}}
                        <input type="number" wire:model="tiers.{{ $i }}.price" placeholder="Harga"
                            class="w-full border rounded-md px-3 py-2" />

                        {{-- Aksi --}}
                        @if ($i === count($tiers) - 1)
                            <button type="button" wire:click="removeTier({{ $i }})"
                                class="flex items-center justify-center text-red-500 hover:text-red-700"
                                title="Hapus">
                                <x-heroicon-o-trash class="w-5 h-5" />
                            </button>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-muted-foreground">Belum ada tingkat harga</p>
                @endforelse
            </div>

        </div>

        <div class="flex justify-end gap-4 w-full">
            <button type="button" wire:click="back"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-transparent border border-gray-300 rounded-md hover:bg-gray-100">
                Kembali
            </button>

            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary rounded flex gap-2">
                <x-heroicon-o-plus class="w-5 h-5" />
                Simpan Produk
            </button>
        </div>

    </form>
</div>
