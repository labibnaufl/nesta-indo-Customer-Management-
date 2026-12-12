@extends('layouts.app')

@section('title', 'Detail Customer')

@section('breadcrumb')
<a href="{{ route('customers.index') }}" class="hover:text-zinc-900">Dashboard</a>
<span class="text-zinc-300">/</span>
<a href="{{ route('customers.index') }}" class="hover:text-zinc-900">Customer</a>
<span class="text-zinc-300">/</span>
<span class="text-zinc-900 font-medium">Detail</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-2">
        <h1 class="text-3xl font-bold tracking-tight">Detail Customer</h1>
        <p class="text-zinc-500">Informasi lengkap customer.</p>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white">
        <div class="p-6" id="detailBody">
            <p class="text-sm text-zinc-500">Memuat data customer...</p>
        </div>
        <div class="flex justify-end gap-2 border-t border-zinc-200 p-4" id="detailFooter" style="display:none">
            <a href="{{ route('customers.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100">Kembali</a>
            <a href="/customers/{{ $id }}/edit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
        </div>
    </div>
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
