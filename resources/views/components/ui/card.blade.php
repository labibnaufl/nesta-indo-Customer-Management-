@props(['padded' => true])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-zinc-200 bg-white shadow-none']) }}>
    @isset($header)
        <div class="border-b border-zinc-200 {{ $padded ? 'p-4' : '' }}">{{ $header }}</div>
    @endisset

    <div class="{{ $padded ? 'p-6' : '' }}">{{ $slot }}</div>

    @isset($footer)
        <div class="border-t border-zinc-200 {{ $padded ? 'p-4' : '' }}">{{ $footer }}</div>
    @endisset
</div>
