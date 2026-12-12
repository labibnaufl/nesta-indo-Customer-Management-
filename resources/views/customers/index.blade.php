@extends('layouts.app')

@section('title', 'Customer')

@section('breadcrumb')
<a href="{{ route('customers.index') }}" class="hover:text-zinc-900">Dashboard</a>
<span class="text-zinc-300">/</span>
<span class="text-zinc-900 font-medium">Customer</span>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-2">
        <h1 class="text-3xl font-bold tracking-tight">Customer</h1>
        <p class="text-zinc-500">Kelola data customer melalui REST API.</p>
    </div>

    <div id="alertBox"></div>

    <div class="rounded-xl border border-zinc-200 bg-white">
        <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between border-b border-zinc-200">
            <input id="searchInput" type="text" placeholder="Cari nama, email, no. HP..."
                class="w-full sm:max-w-xs rounded-lg border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Customer
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 text-left text-xs uppercase tracking-wider text-zinc-500">
                        <th class="px-4 py-3 font-medium">#</th>
                        <th class="px-4 py-3 font-medium">Nama</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">No. HP</th>
                        <th class="px-4 py-3 font-medium">Alamat</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="customerRows">
                    <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-500">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-zinc-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-zinc-500" id="pageInfo"></p>
            <div class="flex items-center gap-1" id="pagination"></div>
        </div>
    </div>
</div>

<!-- Dialog konfirmasi hapus -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/50" data-close-modal></div>
    <div class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
        <h3 class="text-lg font-semibold">Hapus Customer?</h3>
        <p class="mt-2 text-sm text-zinc-600">Yakin ingin menghapus customer <span id="deleteName" class="font-semibold text-zinc-900"></span>? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" data-close-modal class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100">Batal</button>
            <button type="button" id="confirmDeleteBtn" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const API = '/api/customers';
let deleteId = null;
let currentPage = 1;
let currentSearch = '';

function showAlert(message, type = 'success') {
    const styles = type === 'success'
        ? 'border-green-200 bg-green-50 text-green-800'
        : 'border-red-200 bg-red-50 text-red-700';
    document.getElementById('alertBox').innerHTML =
        `<div class="rounded-lg border px-4 py-3 text-sm ${styles}">${message}</div>`;
}

function escapeHtml(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

async function loadCustomers(page = 1) {
    currentPage = page;
    const params = new URLSearchParams({ page, per_page: 10 });
    if (currentSearch) params.set('search', currentSearch);

    const res = await fetch(`${API}?${params.toString()}`, {
        headers: { 'Accept': 'application/json' }
    });
    if (!res.ok) {
        document.getElementById('customerRows').innerHTML =
            '<tr><td colspan="6" class="px-4 py-8 text-center text-red-600">Gagal memuat data dari API.</td></tr>';
        return;
    }
    const json = await res.json();
    const rows = document.getElementById('customerRows');

    if (json.data.length === 0) {
        rows.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-zinc-500">Belum ada data customer.</td></tr>';
    } else {
        rows.innerHTML = json.data.map((c, i) => `
            <tr class="border-b border-zinc-100 last:border-0 hover:bg-zinc-50">
                <td class="px-4 py-3 text-zinc-500">${json.from + i}</td>
                <td class="px-4 py-3 font-medium">${escapeHtml(c.name)}</td>
                <td class="px-4 py-3 text-zinc-600">${escapeHtml(c.email)}</td>
                <td class="px-4 py-3 text-zinc-600">${escapeHtml(c.phone_number)}</td>
                <td class="px-4 py-3 text-zinc-600 max-w-56 truncate">${escapeHtml(c.address ?? '-')}</td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-1.5">
                        <a href="/customers/${c.id}" class="rounded-md border border-zinc-300 px-2.5 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-100">Detail</a>
                        <a href="/customers/${c.id}/edit" class="rounded-md bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                        <button onclick="askDelete(${c.id}, '${escapeHtml(c.name)}')" class="rounded-md bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-red-700">Hapus</button>
                    </div>
                </td>
            </tr>`).join('');
    }

    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    const btn = (label, page, disabled = false, active = false) => `
        <button ${disabled ? 'disabled' : `onclick="loadCustomers(${page})"`}
            class="min-w-8 rounded-md px-2.5 py-1.5 text-xs font-medium ${active ? 'bg-blue-600 text-white' : 'border border-zinc-300 text-zinc-700 hover:bg-zinc-100'} disabled:opacity-40">${label}</button>`;
    pagination.innerHTML =
        btn('&laquo;', json.current_page - 1, !json.prev_page_url) +
        Array.from({ length: json.last_page }, (_, i) => btn(i + 1, i + 1, false, json.current_page === i + 1)).join('') +
        btn('&raquo;', json.current_page + 1, !json.next_page_url);

    document.getElementById('pageInfo').textContent =
        `Menampilkan ${json.from ?? 0} - ${json.to ?? 0} dari ${json.total} data`;
}

function openModal() {
    const m = document.getElementById('deleteModal');
    m.classList.remove('hidden');
    m.classList.add('flex');
}
function closeModal() {
    const m = document.getElementById('deleteModal');
    m.classList.add('hidden');
    m.classList.remove('flex');
    deleteId = null;
}

function askDelete(id, name) {
    deleteId = id;
    document.getElementById('deleteName').textContent = name;
    openModal();
}

document.querySelectorAll('[data-close-modal]').forEach(el => {
    el.addEventListener('click', closeModal);
});

document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
    if (!deleteId) return;
    const res = await fetch(`${API}/${deleteId}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    });
    closeModal();
    if (res.ok) {
        showAlert('Customer berhasil dihapus.');
        loadCustomers(1);
    } else {
        showAlert('Gagal menghapus customer.', 'error');
    }
});

let searchTimer = null;
document.getElementById('searchInput').addEventListener('input', (e) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        currentSearch = e.target.value.trim();
        loadCustomers(1);
    }, 400);
});

loadCustomers(1);

if (new URLSearchParams(window.location.search).get('success') === '1') {
    showAlert('Customer berhasil ditambahkan.');
}
</script>
@endsection
