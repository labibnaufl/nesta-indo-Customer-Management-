@extends('layouts.app')

@section('title', 'Edit Customer')

@section('breadcrumb')
    <x-ui.breadcrumb :items="[
        ['label' => 'Dashboard', 'href' => route('customers.index')],
        ['label' => 'Customer', 'href' => route('customers.index')],
        ['label' => 'Edit'],
    ]" />
@endsection

@section('content')
<div class="space-y-6">
    <x-ui.page-header title="Edit Customer" subtitle="Perbarui data customer di bawah ini." />

    <x-ui.card>
        <div id="formAlert"></div>
        <form id="editForm" novalidate class="space-y-5" style="display:none">
            <x-ui.field label="Nama" field="name" required>
                <x-ui.input id="field-name" type="text" />
            </x-ui.field>
            <x-ui.field label="Email" field="email" required>
                <x-ui.input id="field-email" type="email" />
            </x-ui.field>
            <x-ui.field label="No. HP" field="phone_number" required>
                <x-ui.input id="field-phone_number" type="text" />
            </x-ui.field>
            <x-ui.field label="Alamat" field="address">
                <x-ui.textarea id="field-address" rows="3" />
            </x-ui.field>
            <div class="flex justify-end gap-2 pt-1">
                <x-ui.button :href="route('customers.index')" variant="secondary">Kembali</x-ui.button>
                <x-ui.button type="submit" variant="primary">Update</x-ui.button>
            </div>
        </form>
        <p id="loadingText" class="text-sm text-zinc-500">Memuat data customer...</p>
    </x-ui.card>
</div>
@endsection

@section('scripts')
<script>
const customerId = {{ $id }};

async function loadCustomer() {
    const res = await fetch(`/api/customers/${customerId}`, {
        headers: { 'Accept': 'application/json' }
    });
    if (res.status === 404) {
        document.getElementById('loadingText').textContent = 'Customer tidak ditemukan.';
        return;
    }
    if (!res.ok) {
        document.getElementById('loadingText').textContent = 'Gagal memuat data dari API.';
        return;
    }
    const { data } = await res.json();
    document.getElementById('field-name').value = data.name ?? '';
    document.getElementById('field-email').value = data.email ?? '';
    document.getElementById('field-phone_number').value = data.phone_number ?? '';
    document.getElementById('field-address').value = data.address ?? '';
    document.getElementById('loadingText').style.display = 'none';
    document.getElementById('editForm').style.display = 'block';
}

document.getElementById('editForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    clearErrors();

    const payload = {
        name: document.getElementById('field-name').value,
        email: document.getElementById('field-email').value,
        phone_number: document.getElementById('field-phone_number').value,
        address: document.getElementById('field-address').value || null,
    };

    const res = await fetch(`/api/customers/${customerId}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload),
    });

    if (res.ok) {
        window.location.href = "{{ route('customers.index') }}";
        return;
    }

    if (res.status === 422) {
        const json = await res.json();
        showErrors(json.errors || {});
        return;
    }

    document.getElementById('formAlert').innerHTML =
        '<div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">Gagal mengupdate customer.</div>';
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

loadCustomer();
</script>
@endsection
