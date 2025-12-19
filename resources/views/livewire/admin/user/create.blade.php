<div class="space-y-6 max-w-xl">
    <div class="space-y-2">
        <h1 class="text-3xl font-bold text-foreground">Tambah User</h1>
    </div>
    <form wire:submit.prevent="store" class="space-y-4">
        <div class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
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
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input
                    type="text"
                    wire:model="username"
                    id="username"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md"
                />
                @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                <input
                    type="email"
                    wire:model="email"
                    id="email"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md"
                />
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="role_id" class="block text-sm font-medium text-gray-700">Role <span class="text-red-500">*</span></label>
                <select wire:model="role_id" class="w-full px-4 py-2 border border-gray-300 rounded-md">
                    <option selected value="">Select a state...</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <input type="file" wire:model="avatar">
                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" class="w-20 h-20 rounded-full mt-2">
                @endif
                @error('avatar')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="space-y-2">
            <button type="submit" class="w-full bg-primary hover:bg-primary/80 text-white font-semibold py-2 rounded-lg">Simpan</button>
        </div>
    </form>
</div>