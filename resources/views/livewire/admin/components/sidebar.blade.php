<div
    class="fixed inset-y-0 left-0 z-50 w-64 bg-card border-r transform transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-0 -translate-x-full">
    <div class="flex flex-col h-full">
        <div class="flex items-center justify-between p-4 border-b">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <span class="text-primary-foreground font-bold text-sm">R</span>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-primary">RiceShop</h1>
                    <p class="text-xs text-muted-foreground">Admin Panel</p>
                </div>
            </div>
            <button variant="ghost" size="sm" class="lg:hidden">
                {{-- <X class="h-4 w-4" /> --}}
            </button>
        </div>
        <div class="flex-1 p-4 space-y-2">
            <a href="{{ route('cms.dashboard') }}" wire:current="bg-primary text-primary-foreground"
                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            text-muted-foreground hover:text-foreground hover:bg-muted">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-home class="w-5 h-5" />
                    <span>Dashboard</span>
                </div>
            </a>
            <a href="{{ route('cms.productCategory') }}" wire:current="bg-primary text-primary-foreground"
                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            text-muted-foreground hover:text-foreground hover:bg-muted">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-squares-2x2 class="w-5 h-5" />
                    <span>Product Category</span>
                </div>
            </a>
            <a href="{{ route('cms.product') }}" wire:current="bg-primary text-primary-foreground"
                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            text-muted-foreground hover:text-foreground hover:bg-muted">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-cube class="w-5 h-5" />
                    <span>Product</span>
                </div>
            </a>
            <a href="{{ route('cms.productUnit') }}" wire:current="bg-primary text-primary-foreground"
                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            text-muted-foreground hover:text-foreground hover:bg-muted">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-scale class="w-5 h-5" />
                    <span>Product Unit</span>
                </div>
            </a>
            <a href="{{ route('cms.stockAdjusment') }}" wire:current="bg-primary text-primary-foreground"
                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            text-muted-foreground hover:text-foreground hover:bg-muted">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-archive-box class="w-5 h-5" />
                    <span>Stock Adjustment</span>
                </div>
            </a>
            <a href="{{ route('cms.role') }}" wire:current="bg-primary text-primary-foreground"
                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            text-muted-foreground hover:text-foreground hover:bg-muted">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-key class="w-5 h-5" />
                    <span>Role</span>
                </div>
            </a>
            <a href="{{ route('cms.user') }}" wire:current="bg-primary text-primary-foreground"
                class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            text-muted-foreground hover:text-foreground hover:bg-muted">
                <div class="flex items-center space-x-3">
                    <x-heroicon-o-users class="w-5 h-5" />
                    <span>User</span>
                </div>
            </a>
        </div>
        <div class="border-t border-sidebar-border p-4">
            <div class="flex items-center gap-3 rounded-lg bg-sidebar-accent">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-semibold text-primary-foreground">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-sidebar-foreground">{{ $user->name }}</p>
                    <p class="text-xs text-muted-foreground">{{ $user->email }}</p>
                </div>
            </div>
            <button wire:click="logout"
                class="mt-4 flex w-full justify-start gap-2 text-sm font-medium text-muted-foreground hover:text-destructive">
                <x-heroicon-o-arrow-right-end-on-rectangle class="h-5 w-5" />
                Logout
            </button>
        </div>
    </div>
</div>
