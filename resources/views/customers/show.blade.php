@extends('layouts.app')

@section('title', 'Detail Customer')

@section('content')
<h3 class="mb-3">Detail Customer</h3>

<div class="card">
    <div class="card-body" id="detailBody">
        <p class="text-muted">Memuat data customer...</p>
    </div>
    <div class="card-footer" id="detailFooter" style="display:none">
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="/customers/{{ $id }}/edit" class="btn btn-warning">Edit</a>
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
        body.innerHTML = '<div class="alert alert-warning">Customer tidak ditemukan.</div>';
        return;
    }
    if (!res.ok) {
        body.innerHTML = '<div class="alert alert-danger">Gagal memuat data dari API.</div>';
        return;
    }
    const { data } = await res.json();
    body.innerHTML = `
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">${data.name}</dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9">${data.email}</dd>
            <dt class="col-sm-3">No. HP</dt><dd class="col-sm-9">${data.phone_number}</dd>
            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">${data.address ?? '-'}</dd>
            <dt class="col-sm-3">Dibuat</dt><dd class="col-sm-9">${data.created_at ?? '-'}</dd>
        </dl>`;
    document.getElementById('detailFooter').style.display = 'block';
})();
</script>
@endsection
