@extends('layouts.app')

@section('title', 'Detail Customer')

@section('breadcrumb')
    <x-ui.breadcrumb :items="[
        ['label' => 'Dashboard', 'href' => route('customers.index')],
        ['label' => 'Customer', 'href' => route('customers.index')],
        ['label' => 'Detail'],
    ]" />
@endsection

@section('content')
<div class="space-y-6">
    <x-ui.page-header title="Detail Customer" subtitle="Informasi lengkap customer." />

    <x-ui.card :padded="false">
        <div class="p-6" id="detailBody">
            <p class="text-sm text-zinc-500">Memuat data customer...</p>
        </div>
        <x-slot:footer>
            <div class="flex justify-end gap-2" id="detailFooter" style="display:none">
                <x-ui.button :href="route('customers.index')" variant="secondary">Kembali</x-ui.button>
                <x-ui.button href="/customers/{{ $id }}/edit" variant="primary">Edit</x-ui.button>
            </div>
        </x-slot:footer>
    </x-ui.card>
</div>
@endsection

@section('scripts')
<script>
(async function () {
    const res = await fetch(`/api/customers/{{ $id }}`, {
        headers: { 'Accept': 'application/json' }
    });
    const body = document.getElementById('detailBody');
    if (res.status === 404) {
        body.innerHTML = '<div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Customer tidak ditemukan.</div>';
        return;
    }
    if (!res.ok) {
        body.innerHTML = '<div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">Gagal memuat data dari API.</div>';
        return;
    }
    const { data } = await res.json();
    const row = (label, value) => `
        <div class="grid grid-cols-3 gap-4 py-3 border-b border-zinc-100 last:border-0">
            <dt class="text-sm text-zinc-500">${label}</dt>
            <dd class="col-span-2 text-sm font-medium">${value}</dd>
        </div>`;
    body.innerHTML = `<dl>${row('Nama', data.name)}${row('Email', data.email)}${row('No. HP', data.phone_number)}${row('Alamat', data.address ?? '-')}${row('Dibuat', data.created_at ?? '-')}</dl>`;
    document.getElementById('detailFooter').style.display = 'flex';
})();
</script>
@endsection
