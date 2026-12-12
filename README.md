# Customer Management — Studi Kasus Fullstack Developer

Stack: **PHP Laravel 12**, **MySQL 8**, **React 19 + React Router + Tailwind v4 + Lucide** (via Vite, satu repo & satu server).

## Fitur

**Bagian 1 — REST API** (`routes/api.php` → `App\Http\Controllers\Api\CustomerController`):
- `GET /api/customers` — list + pagination (`?page=`, `?per_page=`, maks 100)
  + search (`?search=` nama/email/no. HP), filter alamat (`?address=filled|empty`),
  sort (`?sort=latest|oldest|name`)
- `POST /api/customers` — tambah customer
- `GET /api/customers/{id}` — detail customer
- `PUT /api/customers/{id}` — update customer
- `DELETE /api/customers/{id}` — hapus customer

Validasi: `name` wajib · `email` wajib, format email, unique · `phone_number` wajib · `address` opsional.

**Bagian 2 — Web Admin** (React SPA, adaptasi layout admin Simpul Negeri — sidebar inset,
breadcrumb, stat cards, tabel shadcn, ikon Lucide; aksen kuning diganti biru):
Halaman web **murni mengonsumsi REST API di atas via `fetch()`** dari browser —
Laravel hanya menyajikan satu entry view (`resources/views/app.blade.php`),
**tanpa query DB/Eloquent langsung** dari sisi web.
- Dashboard `/`: stat cards (total customer, baru 7 hari, alamat terisi) + tabel customer terbaru
- List `/customers`: tabel + pagination + search + filter alamat & urutan + dialog konfirmasi hapus
- List customer: tabel + pagination
- Form tambah + validasi (pesan error 422 dari API ditampilkan per field)
- Form edit terisi otomatis dari `GET /api/customers/{id}`
- Hapus dengan dialog konfirmasi (Bootstrap modal) + `DELETE /api/...`

## Cara menjalankan (lokal)

Syarat: PHP >= 8.2 (dengan ekstensi `pdo_mysql`), Composer, MySQL.

```bash
cd customer-management
composer install
cp .env.example .env
php artisan key:generate

# asset frontend (Tailwind v4 + Alpine.js via Vite)
npm install
npm run build   # atau: npm run dev saat development

# buat database MySQL
mysql -u root -e "CREATE DATABASE customer_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# sesuaikan .env bila perlu (DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD)
php artisan migrate --seed   # seed: 1 user demo + 15 customer contoh (untuk pagination)

php artisan serve            # buka http://localhost:8000/customers
```

> Catatan: halaman web memanggil API dari browser (`fetch('/api/...')`),
> jadi cukup **satu** proses `php artisan serve` — tidak ada deadlock self-request.

## Contoh request API

```bash
# list (paginasi)
curl "http://localhost:8000/api/customers?page=1&per_page=10" -H "Accept: application/json"

# tambah
curl -X POST http://localhost:8000/api/customers \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"name":"Budi","email":"budi@example.com","phone_number":"08123456789","address":"Jl. Merdeka 1"}'

# detail / update / hapus
curl http://localhost:8000/api/customers/1 -H "Accept: application/json"
curl -X PUT http://localhost:8000/api/customers/1 \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"name":"Budi U","email":"budi@example.com","phone_number":"089999","address":null}'
curl -X DELETE http://localhost:8000/api/customers/1 -H "Accept: application/json"
```

Respons error validasi: `422` dengan body `{ "message": ..., "errors": { "field": [...] } }`;
data tidak ditemukan: `404` dengan `{ "message": "Customer not found." }`.

## Struktur penting

| Path | Keterangan |
|---|---|
| `database/migrations/*_create_customers_table.php` | Skema tabel `customers` |
| `app/Models/Customer.php` | Model + `$fillable` |
| `app/Http/Controllers/Api/CustomerController.php` | CRUD REST API + validasi |
| `app/Http/Controllers/Web/CustomerWebController.php` | *(dihapus — digantikan React SPA)* |
| `resources/views/app.blade.php` | Entry tunggal React SPA |
| `resources/js/` | `App.jsx` (router), `components/AdminLayout.jsx` (sidebar+breadcrumb), `components/ui.jsx` (Button/Card/Input/Modal/dsb), `pages/` (Index, Form, Show), `lib/api.js` (client REST API) |
| `routes/web.php` | Redirect `/` + catch-all `/customers{any?}` ke entry React |
| `database/factories/CustomerFactory.php` + `database/seeders/CustomerSeeder.php` | Data contoh |
| `routes/api.php` / `routes/web.php` | Definisi route API & web |
