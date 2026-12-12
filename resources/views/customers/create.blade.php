@extends('layouts.app')

@section('title', 'Tambah Customer')

@section('content')
<h3 class="mb-3">Tambah Customer</h3>

<div class="card">
    <div class="card-body">
        <div id="formAlert"></div>
        <form id="createForm" novalidate>
            <div class="mb-3">
                <label class="form-label">Nama *</label>
                <input type="text" name="name" class="form-control" id="field-name">
                <div class="invalid-feedback" id="error-name"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" id="field-email">
                <div class="invalid-feedback" id="error-email"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">No. HP *</label>
                <input type="text" name="phone_number" class="form-control" id="field-phone_number">
                <div class="invalid-feedback" id="error-phone_number"></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" id="field-address" rows="3"></textarea>
                <div class="invalid-feedback" id="error-address"></div>
            </div>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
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
        '<div class="alert alert-danger">Gagal menyimpan customer.</div>';
});

function clearErrors() {
    ['name', 'email', 'phone_number', 'address'].forEach(f => {
        document.getElementById('field-' + f).classList.remove('is-invalid');
        document.getElementById('error-' + f).textContent = '';
    });
}

function showErrors(errors) {
    Object.entries(errors).forEach(([field, messages]) => {
        const input = document.getElementById('field-' + field);
        const err = document.getElementById('error-' + field);
        if (input && err) {
            input.classList.add('is-invalid');
            err.textContent = messages[0];
        }
    });
}
</script>
@endsection
