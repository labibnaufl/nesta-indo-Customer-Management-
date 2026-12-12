@extends('layouts.app')

@section('title', 'List Customer')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>List Customer</h3>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Tambah Customer</a>
</div>

<div id="alertBox"></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th style="width: 220px">Aksi</th>
                </tr>
            </thead>
            <tbody id="customerRows">
                <tr><td colspan="6" class="text-center py-4">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-3">
    <ul class="pagination" id="pagination"></ul>
</nav>
<p class="text-muted small" id="pageInfo"></p>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus customer <strong id="deleteName"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const API = '/api/customers';
let deleteId = null;

function showAlert(message, type = 'success') {
    document.getElementById('alertBox').innerHTML =
        `<div class="alert alert-${type}">${message}</div>`;
}

async function loadCustomers(page = 1) {
    const res = await fetch(`${API}?page=${page}&per_page=10`, {
        headers: { 'Accept': 'application/json' }
    });
    if (!res.ok) {
        document.getElementById('customerRows').innerHTML =
            '<tr><td colspan="6" class="text-center text-danger py-4">Gagal memuat data dari API.</td></tr>';
        return;
    }
    const json = await res.json();
    const rows = document.getElementById('customerRows');

    if (json.data.length === 0) {
        rows.innerHTML = '<tr><td colspan="6" class="text-center py-4">Belum ada data customer.</td></tr>';
    } else {
        rows.innerHTML = json.data.map((c, i) => `
            <tr>
                <td>${json.from + i}</td>
                <td>${escapeHtml(c.name)}</td>
                <td>${escapeHtml(c.email)}</td>
                <td>${escapeHtml(c.phone_number)}</td>
                <td>${escapeHtml(c.address ?? '-')}</td>
                <td>
                    <a href="/customers/${c.id}" class="btn btn-sm btn-info">Detail</a>
                    <a href="/customers/${c.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger" onclick="askDelete(${c.id}, '${escapeHtml(c.name)}')">Hapus</button>
                </td>
            </tr>`).join('');
    }

    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    for (let p = 1; p <= json.last_page; p++) {
        pagination.innerHTML += `
            <li class="page-item ${json.current_page === p ? 'active' : ''}">
                <a class="page-link" href="#" onclick="event.preventDefault(); loadCustomers(${p})">${p}</a>
            </li>`;
    }
    document.getElementById('pageInfo').textContent =
        `Menampilkan ${json.from ?? 0} - ${json.to ?? 0} dari ${json.total} data`;
}

function escapeHtml(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function askDelete(id, name) {
    deleteId = id;
    document.getElementById('deleteName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
    if (!deleteId) return;
    const res = await fetch(`${API}/${deleteId}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    });
    bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
    if (res.ok) {
        showAlert('Customer berhasil dihapus.');
loadCustomers(1);

if (new URLSearchParams(window.location.search).get('success') === '1') {
    showAlert('Customer berhasil ditambahkan.');
}
    } else {
        showAlert('Gagal menghapus customer.', 'danger');
    }
    deleteId = null;
});

loadCustomers(1);
</script>
@endsection
