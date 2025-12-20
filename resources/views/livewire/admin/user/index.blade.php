<div class="space-y-8">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-balance">User Management</h1>
            <p class="mt-2 text-muted-foreground">Kelola akses dan permission user</p>
        </div>
        <button wire:click="create" class="px-4 py-2 text-sm font-medium text-white bg-primary rounded gap-2 flex">
            <x-heroicon-o-plus class="w-5 h-5" />
            Tambah User
        </button>
    </div>

    <div class="mb-6 flex flex-col gap-4 md:flex-row">
        <div class="relative flex-1">
            <x-heroicon-o-magnifying-glass
                class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
            <input type="text" placeholder="Cari user..." wire:model.live.debounce.500ms="search" id="search"
                class="pl-10 border rounded-md px-3 py-2" />
        </div>
    </div>


    <table
        class="w-full text-sm text-left text-gray-500 dark:text-gray-400 overflow-hidden rounded-lg border border-gray-200 shadow">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    #
                </th>
                <th scope="col" class="px-6 py-3">
                    Nama
                </th>
                <th scope="col" class="px-6 py-3">
                    Email
                </th>
                <th scope="col" class="px-6 py-3">
                    Username
                </th>
                <th scope="col" class="px-6 py-3">
                    Role
                </th>
                <th scope="col" class="px-6 py-3">
                    Aksi
                </th>
            </tr>
        </thead>
        <tbody class="divide-y" wire:loading.remove wire:target="search">
            @forelse ($users as $user)
                @php
                    $index = $loop->iteration;
                @endphp
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700" wire:key="user-{{ $user->id }}">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $users->firstItem() + $index - 1 }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $user->name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->email }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->username ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->role->role_name }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <button wire:click="edit({{ $user->id }})"
                                class="px-4 py-2 text-sm text-white bg-blue-500 rounded-lg hover:bg-blue-600 gap-2 flex">
                                <x-heroicon-o-pencil-square class="w-5 h-5" />
                                Edit
                            </button>

                            <button wire:click="delete({{ $user->id }})"
                                class="px-4 py-2 text-sm text-white bg-red-500 rounded-lg hover:bg-red-600 gap-2 flex">
                                <x-heroicon-o-trash class="w-5 h-5" />
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        No users found
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tbody wire:loading wire:target="search">
            <tr>
                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                    Memuat user...
                </td>
            </tr>
        </tbody>
    </table>

    <div wire:loading.remove wire:target="search" class="flex items-center justify-between ">
        <span class="text-sm text-gray-500">
            Menampilkan {{ $users->firstItem() }}
            sampai {{ $users->lastItem() }}
            dari {{ $users->total() }} data
        </span>

        {{ $users->links() }}
    </div>
    <div wire:loading wire:target="search"></div>
</div>
