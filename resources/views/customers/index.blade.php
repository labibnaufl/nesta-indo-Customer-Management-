@extends('layouts.app')

@section('title', 'Customer')

@section('breadcrumb')
    <x-ui.breadcrumb :items="[
        ['label' => 'Dashboard', 'href' => route('customers.index')],
        ['label' => 'Customer'],
    ]" />
@endsection

@section('content')
<div x-data="{ deleteOpen: false, deleteId: null, deleteName: '' }" class="space-y-6">
    <x-ui.page-header title="Customer" subtitle="Kelola data customer melalui REST API." />

    <div id="alertBox"></div>

    <x-ui.card :padded="false">
        <x-slot:header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <x-ui.input id="searchInput" type="text" placeholder="Cari nama, email, no. HP..." class="sm:max-w-xs" />
                <x-ui.button :href="route('customers.create')" variant="primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Customer
                </x-ui.button>
            </div>
        </x-slot:header>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 text-left text-xs uppercase tracking-wider text-zinc-500">
                        <th class="px-4 py-3 font-medium">#</th>
                        <th class="px-4 py-3 font-medium">Nama</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">No. HP</th>
                        <th class="px-4 py-3 font-medium">Alamat</th>
                        <th class="px-4 py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody id="customerRows">
                    <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-500">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>

        <x-slot:footer>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-zinc-500" id="pageInfo"></p>
                <div class="flex items-center gap-1" id="pagination"></div>
            </div>
        </x-slot:footer>
    </x-ui.card>

    <x-ui.modal show="deleteOpen" close="deleteOpen = false" title="Hapus Customer?">
        Yakin ingin menghapus customer <span x-text="deleteName" class="font-semibold text-zinc-900"></span>?
        Tindakan ini tidak dapat dibatalkan.
        <x-slot:footer>
            <x-ui.button variant="secondary" @click="deleteOpen = false">Batal</x-ui.button>
            <x-ui.button variant="danger" id="confirmDeleteBtn">Ya, Hapus</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>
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
                        <a href="/customers/${c.id}" class="inline-flex items-center rounded-md border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-100">Detail</a>
                        <a href="/customers/${c.id}/edit" class="inline-flex items-center rounded-md bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                        <button data-delete-id="${c.id}" data-delete-name="${escapeHtml(c.name)}" class="inline-flex items-center rounded-md bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white hover:bg-red-700">Hapus</button>
                    </div>
                </td>
            </tr>`).join('');
    }

    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    const btn = (label, page, disabled = false, active = false) => `
        <button ${disabled ? 'disabled' : `data-page="${page}"`}
            class="min-w-8 rounded-md px-2.5 py-1.5 text-xs font-medium ${active ? 'bg-blue-600 text-white' : 'border border-zinc-300 bg-white text-zinc-700 hover:bg-zinc-100'} disabled:opacity-40">${label}</button>`;
    pagination.innerHTML =
        btn('&laquo;', json.current_page - 1, !json.prev_page_url) +
        Array.from({ length: json.last_page }, (_, i) => btn(i + 1, i + 1, false, json.current_page === i + 1)).join('') +
        btn('&raquo;', json.current_page + 1, !json.next_page_url);

    document.getElementById('pageInfo').textContent =
        `Menampilkan ${json.from ?? 0} - ${json.to ?? 0} dari ${json.total} data`;
}

document.getElementById('customerRows').addEventListener('click', (e) => {
    const btn = e.target.closest('[data-delete-id]');
    if (!btn) return;
    deleteId = btn.dataset.deleteId;
    const scope = Alpine.$data(btn.closest('[x-data]'));
    scope.deleteId = deleteId;
    scope.deleteName = btn.dataset.deleteName;
    scope.deleteOpen = true;
});

document.getElementById('pagination').addEventListener('click', (e) => {
    const btn = e.target.closest('[data-page]');
    if (btn) loadCustomers(Number(btn.dataset.page));
});

document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
    if (!deleteId) return;
    const res = await fetch(`${API}/${deleteId}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    });
    const scope = Alpine.$data(document.querySelector('[x-data]'));
    scope.deleteOpen = false;
    if (res.ok) {
        showAlert('Customer berhasil dihapus.');
        loadCustomers(1);
    } else {
        showAlert('Gagal menghapus customer.', 'error');
    }
    deleteId = null;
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
