@extends('layouts.app')

@section('title', 'Tambah Customer')

@section('breadcrumb')
    <x-ui.breadcrumb :items="[
        ['label' => 'Dashboard', 'href' => route('customers.index')],
        ['label' => 'Customer', 'href' => route('customers.index')],
        ['label' => 'Tambah'],
    ]" />
@endsection

@section('content')
<div class="space-y-6">
    <x-ui.page-header title="Tambah Customer" subtitle="Lengkapi data customer baru di bawah ini." />

    <x-ui.card>
        <div id="formAlert"></div>
        <form id="createForm" novalidate class="space-y-5">
            <x-ui.field label="Nama" field="name" required>
                <x-ui.input id="field-name" type="text" placeholder="Nama lengkap customer" />
            </x-ui.field>
            <x-ui.field label="Email" field="email" required>
                <x-ui.input id="field-email" type="email" placeholder="nama@email.com" />
            </x-ui.field>
            <x-ui.field label="No. HP" field="phone_number" required>
                <x-ui.input id="field-phone_number" type="text" placeholder="08xxxxxxxxxx" />
            </x-ui.field>
            <x-ui.field label="Alamat" field="address">
                <x-ui.textarea id="field-address" rows="3" placeholder="Alamat lengkap (opsional)" />
            </x-ui.field>
            <div class="flex justify-end gap-2 pt-1">
                <x-ui.button :href="route('customers.index')" variant="secondary">Kembali</x-ui.button>
                <x-ui.button type="submit" variant="primary">Simpan</x-ui.button>
            </div>
        </form>
    </x-ui.card>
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
        document.getElementById('field-' + f).classList.remove('field-invalid');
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
            input.classList.add('field-invalid');
            err.textContent = messages[0];
            err.classList.remove('hidden');
        }
    });
}
</script>
@endsection
