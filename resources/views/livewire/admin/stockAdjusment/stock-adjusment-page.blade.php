<div class="space-y-8">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-balance">Mutasi Stock</h1>
            <p class="mt-2 text-muted-foreground">Monitor pergerakan stock dan adjustment</p>
        </div>
        <button wire:click="create" class="px-4 py-2 text-sm font-medium text-white bg-primary rounded gap-2 flex">
            <x-heroicon-o-plus class="w-5 h-5" />
            Buat Adjustment
        </button>
    </div>

    <table
        class="w-full text-sm text-left text-gray-500 dark:text-gray-400 overflow-hidden rounded-lg border border-gray-200 shadow">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Produk
                </th>
                <th scope="col" class="px-6 py-3">
                    Selisih
                </th>
                <th scope="col" class="px-6 py-3">
                    Stok Sebelum
                </th>
                <th scope="col" class="px-6 py-3">
                    Stok Sesudah
                </th>
                <th scope="col" class="px-6 py-3">
                    Note
                </th>
                <th scope="col" class="px-6 py-3">
                    Date
                </th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($stockAdjusments as $adj)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700" wire:key="adj-{{ $adj->id }}">
                    <td class="px-6 py-4">
                        {{ $adj->product->name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ number_format($adj->difference ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        {{ number_format($adj->old_stock ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        {{ number_format($adj->new_stock ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $adj->note ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ date('d-m-Y', strtotime($adj->history_date)) }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                        No stock adjustment found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="flex items-center justify-between ">
        <span class="text-sm text-gray-500">
            Menampilkan {{ $stockAdjusments->firstItem() }}
            sampai {{ $stockAdjusments->lastItem() }}
            dari {{ $stockAdjusments->total() }} data
        </span>

        {{ $stockAdjusments->links() }}
    </div>

</div>
