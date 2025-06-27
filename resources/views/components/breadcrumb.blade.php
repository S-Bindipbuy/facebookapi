@props(['icon', 'active' => false, 'link'])
<a href="{{ $link }}">
    <button 
        type="button"
        class="flex-1  border-red-600 py-2 px-4 flex items-center justify-center space-x-1 {{ $active ? 'border-b-2' : '' }}">
        <i class="{{ $icon }}"></i>
        <span>
            {{ $slot }}
        </span>
    </button>
</a>
