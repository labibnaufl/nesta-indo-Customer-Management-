@extends('layouts.app')

@section('title', 'Tambah Customer')

@section('breadcrumb')
<a href="{{ route('customers.index') }}" class="hover:text-zinc-900">Dashboard</a>
<span class="text-zinc-300">/</span>
<a href="{{ route('customers.index') }}" class="hover:text-zinc-900">Customer</a>
<span class="text-zinc-300">/</span>
<span class="text-zinc-900 font-medium">Tambah</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-2">
        <h1 class="text-3xl font-bold tracking-tight">Tambah Customer</h1>
        <p class="text-zinc-500">Lengkapi data customer baru di bawah ini.</p>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6">
        <div id="formAlert"></div>
        <form id="createForm" novalidate class="space-y-5">
            <div>
                <label for="field-name" class="mb-1.5 block text-sm font-medium">Nama *</label>
                <input type="text" id="field-name" placeholder="Nama lengkap customer"
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                <p id="error-name" class="mt-1 hidden text-xs text-red-600"></p>
            </div>
            <div>
                <label for="field-email" class="mb-1.5 block text-sm font-medium">Email *</label>
                <input type="email" id="field-email" placeholder="nama@email.com"
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                <p id="error-email" class="mt-1 hidden text-xs text-red-600"></p>
            </div>
            <div>
                <label for="field-phone_number" class="mb-1.5 block text-sm font-medium">No. HP *</label>
                <input type="text" id="field-phone_number" placeholder="08xxxxxxxxxx"
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                <p id="error-phone_number" class="mt-1 hidden text-xs text-red-600"></p>
            </div>
            <div>
                <label for="field-address" class="mb-1.5 block text-sm font-medium">Alamat</label>
                <textarea id="field-address" rows="3" placeholder="Alamat lengkap (opsional)"
                    class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"></textarea>
                <p id="error-address" class="mt-1 hidden text-xs text-red-600"></p>
            </div>
            <div class="flex justify-end gap-2 pt-1">
                <a href="{{ route('customers.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100">Kembali</a>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('createForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    clearErrors();

    const payload = {
        name: document.getElementById('field-name').value,
        email: document.getElementById('field-email').value,
        phone_number: document.getElementById('field-phone_number').value,
        address: document.getElementById('field-address').value || null,
    };

    const res = await fetch('/api/customers', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload),
    });

    if (res.status === 201) {
        window.location.href = "{{ route('customers.index') }}?success=1";
        return;
    }

    if (res.status === 422) {
        const json = await res.json();
        showErrors(json.errors || {});
        return;
    }

    document.getElementById('formAlert').innerHTML =
        '<div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">Gagal menyimpan customer.</div>';
});

function clearErrors() {
    ['name', 'email', 'phone_number', 'address'].forEach(f => {
        document.getElementById('field-' + f).classList.remove('border-red-500', 'ring-1', 'ring-red-500');
        const err = document.getElementById('error-' + f);
        err.textContent = '';
        err.classList.add('hidden');
    });
}

function showErrors(errors) {
    Object.entries(errors).forEach(([field, messages]) => {
        const input = document.getElementById('field-' + field);
        const err = document.getElementById('error-' + field);
        if (input && err) {
            input.classList.add('border-red-500', 'ring-1', 'ring-red-500');
            err.textContent = messages[0];
            err.classList.remove('hidden');
        }
    });
}
</script>
@endsection
