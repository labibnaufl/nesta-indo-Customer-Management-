@props(['href', 'active' => false])

<a href="{{ $href }}" :class="collapsed && 'justify-center'" @class([
    'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
    'bg-blue-100 text-blue-900' => $active,
    'text-zinc-600 hover:bg-zinc-100' => ! $active,
])>
    {{ $icon }}
    <span x-show="!collapsed" class="truncate">{{ $slot }}</span>
</a>
