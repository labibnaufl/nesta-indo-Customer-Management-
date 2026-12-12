@props(['items' => []])

<nav class="flex min-w-0 items-center gap-1.5 text-sm">
    @foreach ($items as $item)
        @if (! $loop->first)
            <span class="shrink-0 text-zinc-300">/</span>
        @endif
        @isset($item['href'])
            <a href="{{ $item['href'] }}" class="truncate text-zinc-500 hover:text-zinc-900">{{ $item['label'] }}</a>
        @else
            <span class="truncate font-medium text-zinc-900">{{ $item['label'] }}</span>
        @endisset
    @endforeach
</nav>
