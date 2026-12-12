import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import { Pencil } from 'lucide-react';
import { Alert, Button, Card, CardFooter, PageHeader } from '../components/ui';
import { ApiError, customersApi } from '../lib/api';

export default function CustomerShow() {
  const { id } = useParams();
  const [customer, setCustomer] = useState(null);
  const [state, setState] = useState('loading');

  useEffect(() => {
    customersApi
      .get(id)
      .then((c) => {
        setCustomer(c);
        setState('ready');
      })
      .catch((e) => {
        setState(e instanceof ApiError && e.status === 404 ? 'not-found' : 'error');
      });
  }, [id]);

  const rows = customer
    ? [
        ['Nama', customer.name],
        ['Email', customer.email],
        ['No. HP', customer.phone_number],
        ['Alamat', customer.address ?? '-'],
        ['Dibuat', customer.created_at ?? '-'],
      ]
    : [];

  return (
    <div className="space-y-6">
      <PageHeader title="Detail Customer" subtitle="Informasi lengkap customer." />

      <Card className="p-0">
        <div className="p-6">
          {state === 'loading' && <p className="text-sm text-zinc-500">Memuat data customer...</p>}
          {state === 'not-found' && (
            <Alert variant="error">Customer tidak ditemukan.</Alert>
          )}
          {state === 'error' && <Alert variant="error">Gagal memuat data dari API.</Alert>}
          {state === 'ready' && (
            <dl>
              {rows.map(([label, value]) => (
                <div key={label} className="grid grid-cols-3 gap-4 border-b border-zinc-100 py-3 last:border-0">
                  <dt className="text-sm text-zinc-500">{label}</dt>
                  <dd className="col-span-2 text-sm font-medium">{value}</dd>
                </div>
              ))}
            </dl>
          )}
        </div>
        {state === 'ready' && (
          <CardFooter>
            <div className="flex justify-end gap-2">
              <Button to="/customers" variant="secondary">Kembali</Button>
              <Button to={`/customers/${id}/edit`} variant="primary">
                <Pencil className="h-4 w-4" /> Edit
              </Button>
            </div>
          </CardFooter>
        )}
      </Card>
    </div>
  );
}
