@props(['label'])

<div>
    <p x-show="!collapsed" x-cloak class="mb-1 px-3 text-[11px] font-medium uppercase tracking-wider text-zinc-400">{{ $label }}</p>
    <div class="space-y-0.5">{{ $slot }}</div>
</div>
