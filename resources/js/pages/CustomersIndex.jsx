import { useCallback, useEffect, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { ChevronLeft, ChevronRight, Pencil, Plus, Trash2, Users } from 'lucide-react';
import {
  Alert,
  Button,
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
  Input,
  Modal,
  Select,
  Skeleton,
  Table,
  TBody,
  TD,
  TH,
  THead,
  TR,
} from '../components/ui';
import { customersApi } from '../lib/api';

function ListSkeleton() {
  return (
    <div className="space-y-6">
      <div className="space-y-2">
        <Skeleton className="h-10 w-64" />
        <Skeleton className="h-5 w-96" />
      </div>
      <Card>
        <CardHeader>
          <Skeleton className="h-6 w-48" />
          <Skeleton className="h-4 w-80" />
        </CardHeader>
        <CardContent className="space-y-3">
          <Skeleton className="h-10 w-full" />
          <Skeleton className="h-10 w-full" />
          <Skeleton className="h-10 w-full" />
        </CardContent>
      </Card>
    </div>
  );
}

export default function CustomersIndex() {
  const [searchParams, setSearchParams] = useSearchParams();
  const [data, setData] = useState([]);
  const [meta, setMeta] = useState(null);
  const [page, setPage] = useState(1);
  const [input, setInput] = useState('');
  const [search, setSearch] = useState('');
  const [addressFilter, setAddressFilter] = useState('all');
  const [sort, setSort] = useState('latest');
  const [firstLoad, setFirstLoad] = useState(true);
  const [loadError, setLoadError] = useState(false);
  const [notice, setNotice] = useState(null);
  const [deleting, setDeleting] = useState(null);
  const [confirming, setConfirming] = useState(false);

  const load = useCallback(async (pageNum, term, addr, sortBy) => {
    setLoadError(false);
    try {
      const json = await customersApi.list({ page: pageNum, perPage: 10, search: term, address: addr, sort: sortBy });
      setData(json.data);
      setMeta(json);
    } catch {
      setLoadError(true);
    } finally {
      setFirstLoad(false);
    }
  }, []);

  useEffect(() => {
    load(page, search, addressFilter, sort);
  }, [page, search, addressFilter, sort, load]);

  useEffect(() => {
    const t = setTimeout(() => {
      setSearch(input.trim());
      setPage(1);
    }, 400);
    return () => clearTimeout(t);
  }, [input]);

  useEffect(() => {
    if (searchParams.get('success') === '1') {
      setNotice({ type: 'success', text: 'Customer berhasil ditambahkan.' });
      setSearchParams({}, { replace: true });
    }
  }, [searchParams, setSearchParams]);

  const confirmDelete = async () => {
    if (!deleting || confirming) return;
    setConfirming(true);
    try {
      await customersApi.remove(deleting.id);
      setDeleting(null);
      setNotice({ type: 'success', text: 'Customer berhasil dihapus.' });
      setPage(1);
      load(1, search, addressFilter, sort);
    } catch {
      setDeleting(null);
      setNotice({ type: 'error', text: 'Gagal menghapus customer.' });
    } finally {
      setConfirming(false);
    }
  };

  if (firstLoad) return <ListSkeleton />;

  const pageNumbers = meta ? Array.from({ length: meta.last_page }, (_, i) => i + 1) : [];

  return (
    <div className="space-y-6">
      <div className="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 className="text-3xl font-bold tracking-tight">Manajemen Customer</h1>
          <p className="text-zinc-500">Lihat, tambah, ubah, dan hapus data customer.</p>
        </div>
        <Button to="/customers/create" variant="primary">
          <Plus className="size-4" /> Tambah
        </Button>
      </div>

      {notice && <Alert variant={notice.type === 'error' ? 'error' : 'success'}>{notice.text}</Alert>}

      <Card>
        <CardHeader>
          <div className="flex items-center gap-2">
            <Users className="size-5" />
            <CardTitle>Daftar Customer</CardTitle>
          </div>
          <CardDescription>
            Cari, lihat detail, ubah, atau hapus data customer.
          </CardDescription>
        </CardHeader>
        <CardContent className="space-y-4">
          <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
            <Input
              placeholder="Cari nama, email, no. HP..."
              className="sm:max-w-xs"
              value={input}
              onChange={(e) => setInput(e.target.value)}
            />
            <Select
              className="sm:w-44"
              value={addressFilter}
              onChange={(e) => {
                setAddressFilter(e.target.value);
                setPage(1);
              }}
            >
              <option value="all">Semua alamat</option>
              <option value="filled">Alamat terisi</option>
              <option value="empty">Alamat kosong</option>
            </Select>
            <Select
              className="sm:w-44"
              value={sort}
              onChange={(e) => {
                setSort(e.target.value);
                setPage(1);
              }}
            >
              <option value="latest">Terbaru</option>
              <option value="oldest">Terlama</option>
              <option value="name">Nama A–Z</option>
            </Select>
          </div>

          {loadError ? (
            <p className="py-8 text-center text-sm text-red-600">Gagal memuat data dari API.</p>
          ) : (
            <Table>
              <THead>
                <TR>
                  <TH>#</TH>
                  <TH>Nama</TH>
                  <TH>Email</TH>
                  <TH>No. HP</TH>
                  <TH>Alamat</TH>
                  <TH className="text-right">Aksi</TH>
                </TR>
              </THead>
              <TBody>
                {data.length === 0 ? (
                  <TR>
                    <TD colSpan={6} className="py-8 text-center text-zinc-500">
                      Belum ada data customer.
                    </TD>
                  </TR>
                ) : (
                  data.map((c, i) => (
                    <TR key={c.id}>
                      <TD className="text-zinc-500">{meta.from + i}</TD>
                      <TD className="font-medium">{c.name}</TD>
                      <TD className="text-zinc-500">{c.email}</TD>
                      <TD className="text-zinc-500">{c.phone_number}</TD>
                      <TD className="max-w-56 truncate text-zinc-500">{c.address ?? '-'}</TD>
                      <TD>
                        <div className="flex justify-end gap-1.5">
                          <Button to={`/customers/${c.id}`} variant="outline" size="sm">Detail</Button>
                          <Button to={`/customers/${c.id}/edit`} variant="primary" size="sm">
                            <Pencil className="size-3" /> Edit
                          </Button>
                          <Button variant="destructive" size="sm" onClick={() => setDeleting(c)}>
                            <Trash2 className="size-3" /> Hapus
                          </Button>
                        </div>
                      </TD>
                    </TR>
                  ))
                )}
              </TBody>
            </Table>
          )}
        </CardContent>

        {meta && meta.last_page > 0 && (
          <CardFooter className="border-t border-zinc-200 pt-4">
            <div className="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
              <p className="text-xs text-zinc-500">
                Menampilkan {meta.from ?? 0} - {meta.to ?? 0} dari {meta.total} data
              </p>
              {meta.last_page > 1 && (
                <div className="flex items-center gap-1">
                  <PageButton disabled={!meta.prev_page_url} onClick={() => setPage(page - 1)}>
                    <ChevronLeft className="size-4" />
                  </PageButton>
                  {pageNumbers.map((p) => (
                    <PageButton key={p} active={meta.current_page === p} onClick={() => setPage(p)}>
                      {p}
                    </PageButton>
                  ))}
                  <PageButton disabled={!meta.next_page_url} onClick={() => setPage(page + 1)}>
                    <ChevronRight className="size-4" />
                  </PageButton>
                </div>
              )}
            </div>
          </CardFooter>
        )}
      </Card>

      <Modal
        open={!!deleting}
        onClose={() => setDeleting(null)}
        title="Hapus Customer"
        description={
          deleting
            ? `Customer "${deleting.name}" akan dihapus permanen dan tidak dapat dikembalikan.`
            : ''
        }
        footer={
          <>
            <Button variant="outline" onClick={() => setDeleting(null)}>Batal</Button>
            <Button variant="destructive" disabled={confirming} onClick={confirmDelete}>
              {confirming ? 'Menghapus...' : 'Hapus'}
            </Button>
          </>
        }
      />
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
