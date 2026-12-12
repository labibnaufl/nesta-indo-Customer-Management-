import { useCallback, useEffect, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import { ChevronLeft, ChevronRight, Pencil, Plus, Search, Trash2 } from 'lucide-react';
import { Alert, Button, Card, CardFooter, CardHeader, Input, Modal, PageHeader } from '../components/ui';
import { ApiError, customersApi } from '../lib/api';

export default function CustomersIndex() {
  const [searchParams, setSearchParams] = useSearchParams();
  const [data, setData] = useState([]);
  const [meta, setMeta] = useState(null);
  const [page, setPage] = useState(1);
  const [search, setSearch] = useState('');
  const [input, setInput] = useState('');
  const [loading, setLoading] = useState(true);
  const [loadError, setLoadError] = useState(false);
  const [notice, setNotice] = useState(null);
  const [deleting, setDeleting] = useState(null);

  const load = useCallback(async (pageNum, term) => {
    setLoading(true);
    setLoadError(false);
    try {
      const json = await customersApi.list({ page: pageNum, perPage: 10, search: term });
      setData(json.data);
      setMeta(json);
    } catch {
      setLoadError(true);
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    load(page, search);
  }, [page, search, load]);

  useEffect(() => {
    const t = setTimeout(() => {
      setSearch(input.trim());
      setPage(1);
    }, 400);
    return () => clearTimeout(t);
  }, [input]);

  useEffect(() => {
    const t = setTimeout(() => {
      if (searchParams.get('success') === '1') {
        setNotice({ type: 'success', text: 'Customer berhasil ditambahkan.' });
        setSearchParams({}, { replace: true });
      }
    }, 0);
    return () => clearTimeout(t);
  }, [searchParams, setSearchParams]);

  const confirmDelete = async () => {
    if (!deleting) return;
    try {
      await customersApi.remove(deleting.id);
      setDeleting(null);
      setNotice({ type: 'success', text: 'Customer berhasil dihapus.' });
      load(1, search);
      setPage(1);
    } catch {
      setDeleting(null);
      setNotice({ type: 'error', text: 'Gagal menghapus customer.' });
    }
  };

  const pageNumbers = meta ? Array.from({ length: meta.last_page }, (_, i) => i + 1) : [];

  return (
    <div className="space-y-6">
      <PageHeader title="Customer" subtitle="Kelola data customer melalui REST API." />

      {notice && (
        <Alert variant={notice.type === 'error' ? 'error' : 'success'}>{notice.text}</Alert>
      )}

      <Card>
        <CardHeader>
          <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div className="relative w-full sm:max-w-xs">
              <Search className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" />
              <Input
                placeholder="Cari nama, email, no. HP..."
                className="pl-9"
                value={input}
                onChange={(e) => setInput(e.target.value)}
              />
            </div>
            <Button to="/customers/create" variant="primary">
              <Plus className="h-4 w-4" />
              Tambah Customer
            </Button>
          </div>
        </CardHeader>

        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-zinc-200 text-left text-xs uppercase tracking-wider text-zinc-500">
                <th className="px-4 py-3 font-medium">#</th>
                <th className="px-4 py-3 font-medium">Nama</th>
                <th className="px-4 py-3 font-medium">Email</th>
                <th className="px-4 py-3 font-medium">No. HP</th>
                <th className="px-4 py-3 font-medium">Alamat</th>
                <th className="px-4 py-3 text-right font-medium">Aksi</th>
              </tr>
            </thead>
            <tbody>
              {loading ? (
                <tr><td colSpan={6} className="px-4 py-8 text-center text-zinc-500">Memuat data...</td></tr>
              ) : loadError ? (
                <tr><td colSpan={6} className="px-4 py-8 text-center text-red-600">Gagal memuat data dari API.</td></tr>
              ) : data.length === 0 ? (
                <tr><td colSpan={6} className="px-4 py-8 text-center text-zinc-500">Belum ada data customer.</td></tr>
              ) : (
                data.map((c, i) => (
                  <tr key={c.id} className="border-b border-zinc-100 last:border-0 hover:bg-zinc-50">
                    <td className="px-4 py-3 text-zinc-500">{meta.from + i}</td>
                    <td className="px-4 py-3 font-medium">{c.name}</td>
                    <td className="px-4 py-3 text-zinc-600">{c.email}</td>
                    <td className="px-4 py-3 text-zinc-600">{c.phone_number}</td>
                    <td className="max-w-56 truncate px-4 py-3 text-zinc-600">{c.address ?? '-'}</td>
                    <td className="px-4 py-3">
                      <div className="flex justify-end gap-1.5">
                        <Button to={`/customers/${c.id}`} variant="secondary" size="sm">Detail</Button>
                        <Button to={`/customers/${c.id}/edit`} variant="primary" size="sm">
                          <Pencil className="h-3.5 w-3.5" /> Edit
                        </Button>
                        <Button variant="danger" size="sm" onClick={() => setDeleting(c)}>
                          <Trash2 className="h-3.5 w-3.5" /> Hapus
                        </Button>
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>

        <CardFooter>
          <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p className="text-xs text-zinc-500">
              {meta ? `Menampilkan ${meta.from ?? 0} - ${meta.to ?? 0} dari ${meta.total} data` : ''}
            </p>
            {meta && meta.last_page > 1 && (
              <div className="flex items-center gap-1">
                <PageButton disabled={!meta.prev_page_url} onClick={() => setPage(page - 1)}>
                  <ChevronLeft className="h-4 w-4" />
                </PageButton>
                {pageNumbers.map((p) => (
                  <PageButton key={p} active={meta.current_page === p} onClick={() => setPage(p)}>
                    {p}
                  </PageButton>
                ))}
                <PageButton disabled={!meta.next_page_url} onClick={() => setPage(page + 1)}>
                  <ChevronRight className="h-4 w-4" />
                </PageButton>
              </div>
            )}
          </div>
        </CardFooter>
      </Card>

      <Modal
        open={!!deleting}
        onClose={() => setDeleting(null)}
        title="Hapus Customer?"
        footer={
          <>
            <Button variant="secondary" onClick={() => setDeleting(null)}>Batal</Button>
            <Button variant="danger" onClick={confirmDelete}>Ya, Hapus</Button>
          </>
        }
      >
        Yakin ingin menghapus customer{' '}
        <span className="font-semibold text-zinc-900">{deleting?.name}</span>? Tindakan ini
        tidak dapat dibatalkan.
      </Modal>
    </div>
  );
}

function PageButton({ active, children, ...props }) {
  return (
    <button
      className={
        active
          ? 'min-w-8 rounded-md bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white'
          : 'min-w-8 rounded-md border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-100 disabled:opacity-40'
      }
      {...props}
    >
      {children}
    </button>
  );
}
