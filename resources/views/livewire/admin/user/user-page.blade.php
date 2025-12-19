<div>
    @if ($mode === 'index')
        @include('livewire.admin.user.index')
    @elseif ($mode === 'create')
        @include('livewire.admin.user.create')
    @elseif ($mode === 'edit')
        @include('livewire.admin.user.edit')
    @endif
</div>
