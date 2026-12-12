@props(['title', 'subtitle' => null])

<div class="flex flex-col gap-2">
    <h1 class="text-3xl font-bold tracking-tight">{{ $title }}</h1>
    @if ($subtitle)
        <p class="text-zinc-500">{{ $subtitle }}</p>
    @endif
</div>
