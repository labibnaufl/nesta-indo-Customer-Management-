import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { Clock3, MapPinHouse, Users } from 'lucide-react';
import {
  Alert,
  Button,
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
  Skeleton,
  StatCard,
  Table,
  TBody,
  TD,
  TH,
  THead,
  TR,
} from '../components/ui';
import { customersApi } from '../lib/api';

function DashboardSkeleton() {
  return (
    <div className="space-y-8">
      <div className="space-y-2">
        <Skeleton className="h-10 w-48" />
        <Skeleton className="h-5 w-72" />
      </div>
      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <Skeleton className="h-44 rounded-xl" />
        <Skeleton className="h-44 rounded-xl" />
        <Skeleton className="h-44 rounded-xl" />
      </div>
      <Skeleton className="h-80 rounded-xl" />
    </div>
  );
}

export default function Dashboard() {
  const [stats, setStats] = useState(null);
  const [recent, setRecent] = useState([]);
  const [failed, setFailed] = useState(false);

  useEffect(() => {
    let cancelled = false;
    customersApi
      .list({ page: 1, perPage: 100 })
      .then((json) => {
        if (cancelled) return;
        const items = json.data;
        const weekAgo = Date.now() - 7 * 24 * 60 * 60 * 1000;
        setStats({
          total: json.total,
          newWeek: items.filter((c) => new Date(c.created_at).getTime() >= weekAgo).length,
          withAddress: items.filter((c) => c.address).length,
        });
        setRecent(items.slice(0, 5));
      })
      .catch(() => {
        if (!cancelled) setFailed(true);
      });
    return () => {
      cancelled = true;
    };
  }, []);

  if (failed) {
    return (
      <div className="space-y-6">
        <div className="space-y-2">
          <h1 className="text-3xl font-bold tracking-tight">Dashboard</h1>
          <p className="text-zinc-500">Ringkasan data customer.</p>
        </div>
        <Alert variant="error">Gagal memuat data dari API.</Alert>
      </div>
    );
  }

  if (!stats) return <DashboardSkeleton />;

  const cards = [
    { label: 'Total Customer', value: stats.total, suffix: 'Customer', icon: Users, href: '/customers' },
    { label: 'Baru 7 Hari Terakhir', value: stats.newWeek, suffix: 'Customer', icon: Clock3, href: '/customers' },
    { label: 'Alamat Terisi', value: stats.withAddress, suffix: 'Customer', icon: MapPinHouse, href: '/customers' },
  ];

  return (
    <div className="space-y-8">
      <div className="flex flex-col gap-2">
        <h1 className="text-3xl font-bold tracking-tight">Dashboard</h1>
        <p className="text-zinc-500">Ringkasan data customer.</p>
      </div>

      <div className="grid auto-rows-fr gap-4 sm:grid-cols-2 lg:grid-cols-3">
        {cards.map((card) => (
          <StatCard key={card.label} {...card} />
        ))}
      </div>

      <Card>
        <CardHeader>
          <div className="flex items-center gap-2">
            <Users className="size-5" />
            <CardTitle>Customer Terbaru</CardTitle>
          </div>
          <CardDescription>5 customer yang terakhir ditambahkan.</CardDescription>
        </CardHeader>
        <CardContent>
          <Table>
            <THead>
              <TR>
                <TH>Nama</TH>
                <TH>Email</TH>
                <TH>No. HP</TH>
              </TR>
            </THead>
            <TBody>
              {recent.length === 0 ? (
                <TR>
                  <TD colSpan={3} className="py-8 text-center text-zinc-500">
                    Belum ada data customer.
                  </TD>
                </TR>
              ) : (
                recent.map((c) => (
                  <TR key={c.id}>
                    <TD className="font-medium">
                      <Link to={`/customers/${c.id}`} className="hover:text-blue-600 hover:underline">
                        {c.name}
                      </Link>
                    </TD>
                    <TD className="text-zinc-500">{c.email}</TD>
                    <TD className="text-zinc-500">{c.phone_number}</TD>
                  </TR>
                ))
              )}
            </TBody>
          </Table>
        </CardContent>
      </Card>

      <div className="flex justify-end">
        <Button to="/customers/create" variant="primary">
          + Tambah Customer
        </Button>
      </div>
    </div>
  );
}
