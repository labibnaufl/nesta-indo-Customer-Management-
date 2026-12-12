import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { UserPlus } from 'lucide-react';
import {
  Alert,
  Button,
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
  Field,
  Input,
  Skeleton,
  Textarea,
} from '../components/ui';
import { ApiError, customersApi } from '../lib/api';

const EMPTY = { name: '', email: '', phone_number: '', address: '' };

export default function CustomerForm({ mode }) {
  const { id } = useParams();
  const navigate = useNavigate();
  const isEdit = mode === 'edit';

  const [form, setForm] = useState(EMPTY);
  const [errors, setErrors] = useState({});
  const [formError, setFormError] = useState('');
  const [loading, setLoading] = useState(isEdit);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (!isEdit) return;
    customersApi
      .get(id)
      .then((c) =>
        setForm({
          name: c.name ?? '',
          email: c.email ?? '',
          phone_number: c.phone_number ?? '',
          address: c.address ?? '',
        })
      )
      .catch((e) => {
        if (e instanceof ApiError && e.status === 404) setFormError('not-found');
        else setFormError('Gagal memuat data dari API.');
      })
      .finally(() => setLoading(false));
  }, [id, isEdit]);

  const set = (key) => (e) => setForm((f) => ({ ...f, [key]: e.target.value }));

  const submit = async (e) => {
    e.preventDefault();
    if (saving) return;
    setErrors({});
    setFormError('');
    setSaving(true);
    try {
      if (isEdit) {
        await customersApi.update(id, { ...form, address: form.address || null });
        navigate('/customers');
      } else {
        await customersApi.create({ ...form, address: form.address || null });
        navigate('/customers?success=1');
      }
    } catch (err) {
      if (err instanceof ApiError && err.status === 422) {
        setErrors(err.errors);
      } else {
        setFormError(isEdit ? 'Gagal mengupdate customer.' : 'Gagal menyimpan customer.');
      }
    } finally {
      setSaving(false);
    }
  };

  const err = (field) => (errors[field] ? errors[field][0] : '');
  const title = isEdit ? 'Edit Customer' : 'Tambah Customer';

  return (
    <div className="space-y-6">
      <div className="flex flex-col gap-2">
        <h1 className="text-3xl font-bold tracking-tight">{title}</h1>
        <p className="text-zinc-500">
          {isEdit ? 'Perbarui data customer di bawah ini.' : 'Lengkapi data customer baru di bawah ini.'}
        </p>
      </div>

      <Card>
        <CardHeader>
          <div className="flex items-center gap-2">
            <UserPlus className="size-5" />
            <CardTitle>{title}</CardTitle>
          </div>
          <CardDescription>
            Field bertanda * wajib diisi. Email harus unik.
          </CardDescription>
        </CardHeader>
        <CardContent>
          {loading ? (
            <div className="space-y-3">
              <Skeleton className="h-10 w-full" />
              <Skeleton className="h-10 w-full" />
              <Skeleton className="h-10 w-full" />
            </div>
          ) : formError === 'not-found' ? (
            <p className="py-4 text-center text-sm text-zinc-500">Customer tidak ditemukan.</p>
          ) : (
            <>
              {formError && (
                <div className="mb-4">
                  <Alert variant="error">{formError}</Alert>
                </div>
              )}
              <form onSubmit={submit} noValidate className="space-y-5">
                <Field label="Nama" required error={err('name')}>
                  <Input value={form.name} onChange={set('name')} placeholder="Nama lengkap customer" invalid={!!err('name')} />
                </Field>
                <Field label="Email" required error={err('email')}>
                  <Input type="email" value={form.email} onChange={set('email')} placeholder="nama@email.com" invalid={!!err('email')} />
                </Field>
                <Field label="No. HP" required error={err('phone_number')}>
                  <Input value={form.phone_number} onChange={set('phone_number')} placeholder="08xxxxxxxxxx" invalid={!!err('phone_number')} />
                </Field>
                <Field label="Alamat" error={err('address')}>
                  <Textarea rows={3} value={form.address} onChange={set('address')} placeholder="Alamat lengkap (opsional)" invalid={!!err('address')} />
                </Field>
                <div className="flex justify-end gap-2 pt-1">
                  <Button to="/customers" variant="outline">Kembali</Button>
                  <Button type="submit" variant="primary" disabled={saving}>
                    {saving ? 'Menyimpan...' : isEdit ? 'Update' : 'Simpan'}
                  </Button>
                </div>
              </form>
            </>
          )}
        </CardContent>
      </Card>
    </div>
  );
}
