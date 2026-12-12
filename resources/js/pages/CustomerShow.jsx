import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import { Pencil, Users } from 'lucide-react';
import {
  Alert,
  Button,
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
  Skeleton,
} from '../components/ui';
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
      <div className="flex flex-col gap-2">
        <h1 className="text-3xl font-bold tracking-tight">Detail Customer</h1>
        <p className="text-zinc-500">Informasi lengkap customer.</p>
      </div>

      <Card>
        <CardHeader>
          <div className="flex items-center gap-2">
            <Users className="size-5" />
            <CardTitle>{customer ? customer.name : 'Detail Customer'}</CardTitle>
          </div>
          <CardDescription>Data customer sesuai yang tersimpan di database.</CardDescription>
        </CardHeader>
        <CardContent>
          {state === 'loading' && (
            <div className="space-y-3">
              <Skeleton className="h-6 w-full" />
              <Skeleton className="h-6 w-full" />
              <Skeleton className="h-6 w-2/3" />
            </div>
          )}
          {state === 'not-found' && <Alert variant="error">Customer tidak ditemukan.</Alert>}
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
        </CardContent>
        {state === 'ready' && (
          <CardFooter className="border-t border-zinc-200 pt-4">
            <div className="flex w-full justify-end gap-2">
              <Button to="/customers" variant="outline">Kembali</Button>
              <Button to={`/customers/${id}/edit`} variant="primary">
                <Pencil className="size-3" /> Edit
              </Button>
            </div>
          </CardFooter>
        )}
      </Card>
    </div>
  );
}
