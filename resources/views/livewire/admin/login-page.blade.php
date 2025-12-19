<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-50 to-orange-100 p-4">
      {{-- card --}}
      <div class="max-w-md w-full p-6 bg-white rounded-lg shadow-lg">
        <div class="text-center">
          <div class="mx-auto w-16 h-16 bg-primary rounded-lg flex items-center justify-center mb-2">
            <span class="text-primary-foreground font-bold text-2xl">R</span>
          </div>
          <h2 class="text-2xl font-bold text-gray-800">Admin Login</h2>
        </div>
        <form wire:submit.prevent="login" class="mt-4">
          <div class="mb-4">
            <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
            <input type="email" id="email" wire:model="email" class="w-full p-2 border rounded-lg">
            @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
          </div>
          <div class="mb-4">
            <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
            <input type="password" id="password" wire:model="password" class="w-full p-2 border rounded-lg">
            @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
          </div>
          <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 rounded-lg">Login</button>
        </form>
      </div>
</div>
