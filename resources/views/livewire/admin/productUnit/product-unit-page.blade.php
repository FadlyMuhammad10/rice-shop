<div class="space-y-8">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
              <h1 class="text-3xl font-bold tracking-tight text-balance">Unit / Satuan</h1>
              <p class="mt-2 text-muted-foreground">Kelola satuan unit untuk produk</p>
            </div>
            <button
                wire:click="create"
                class="px-4 py-2 text-sm font-medium text-white bg-primary rounded gap-2 flex"
            >
            <x-heroicon-o-plus class="w-5 h-5" />
                Tambah Satuan
            </button>
    </div>

    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 overflow-hidden rounded-lg border border-gray-200 shadow">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        #
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Nama
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Symbol
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($units as $unit)
                    @php
                        $index = $loop->iteration;
                    @endphp
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700" wire:key="unit-{{ $unit->id }}">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $units->firstItem() + $index - 1 }}
                        </th>
                        <td class="px-6 py-4">
                            {{ $unit->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $unit->symbol }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                    <button
                                        wire:click="edit({{ $unit->id }})"
                                        class="px-4 py-2 text-sm text-white bg-blue-500 rounded-lg hover:bg-blue-600 gap-2 flex"
                                    >
                                    <x-heroicon-o-pencil-square class="w-5 h-5" />
                                        Edit
                                    </button>
    
                                    <button
                                        wire:click="delete({{ $unit->id }})"
                                        class="px-4 py-2 text-sm text-white bg-red-500 rounded-lg hover:bg-red-600 gap-2 flex"
                                    >
                                    <x-heroicon-o-trash class="w-5 h-5" />
                                        Delete
                                    </button>
                                </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                No units found
                            </td>
                        </tr>
                @endforelse
            </tbody>
    </table>

    <div class="flex items-center justify-between">
            <span class="text-sm text-gray-500">
                Menampilkan {{ $units->firstItem() }}
                sampai {{ $units->lastItem() }}
                dari {{ $units->total() }} data
            </span>

            {{ $units->links() }}
    </div>

    @if ($showModal)
        <div class="fixed inset-0 flex items-center justify-center z-50">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-50"></div>
            <div class="z-50 w-full max-w-md">
                <div class="relative ">
                    <div class="relativ bg-white rounded-lg shadow">
                        <div class="p-6 space-y-6 ">
                            <div class="flex items-center justify-between">
                                <h2 class="text-xl font-semibold">Product Unit</h2>
                                <button
                                    wire:click="closeModal"
                                    class="text-gray-500 hover:text-gray-700"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-6 h-6"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"
                                        />
                                    </svg>
                                </button>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Unit Name <span class="text-red-500">*</span></label>
                                    <input
                                        type="text"
                                        wire:model="name"
                                        id="name"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md"
                                    />
                                    @error('name')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="symbol" class="block text-sm font-medium text-gray-700">Symbol</label>
                                    <input
                                        type="text"
                                        wire:model="symbol"
                                        id="symbol"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md"
                                    />
                                    @error('symbol')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="flex justify-end space-x-2">
                                <button
                                    wire:click="closeModal"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300"
                                >
                                    Cancel
                                </button>
                                <button
                                    wire:click="save"
                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-500 rounded-md hover:bg-blue-600"
                                >
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
</div>
