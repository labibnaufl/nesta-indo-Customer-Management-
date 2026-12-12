@props(['show', 'close', 'title' => null, 'maxWidth' => 'max-w-md'])

<div x-show="{{ $show }}" x-cloak x-transition.opacity @keydown.escape.window="{{ $close }}" class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" @click="{{ $close }}"></div>
    <div x-show="{{ $show }}" x-transition class="relative w-full {{ $maxWidth }} rounded-xl bg-white p-6 shadow-xl">
        @if ($title)
            <h3 class="text-lg font-semibold">{{ $title }}</h3>
        @endif
        <div class="mt-2 text-sm text-zinc-600">{{ $slot }}</div>
        @isset($footer)
            <div class="mt-6 flex justify-end gap-2">{{ $footer }}</div>
        @endisset
    </div>
</div>
