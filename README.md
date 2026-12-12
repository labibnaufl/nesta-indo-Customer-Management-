# Customer Management — Studi Kasus Fullstack Developer

Aplikasi admin sederhana untuk mengelola data **Customer**, terdiri dari **REST API**
(backend) dan **halaman web admin** (frontend) yang mengonsumsi API tersebut.
Dibuat untuk memenuhi studi kasus: CRUD customer via API + web admin dengan
tabel pagination, form tambah/edit bervalidasi, dan hapus dengan konfirmasi —
di mana **web wajib memakai API, bukan query database langsung**.

## Tech Stack

| Lapisan | Teknologi | Versi / Keterangan |
|---|---|---|
| Backend | PHP Laravel | 12 (REST API, Eloquent, validasi) |
| Database | MySQL | 8 (`customer_management`, tabel `customers`) |
| Frontend | React (SPA dalam repo Laravel) | 19 + React Router 7 |
| Styling | Tailwind CSS via Vite | v4, font Poppins |
| Ikon | Lucide | `lucide-react` |
| Utilitas | tailwind-merge | merge class tanpa konflik |
| Dev server | `php artisan serve` | satu proses (tanpa deadlock, karena API dipanggil dari browser) |

Layout frontend mengadaptasi halaman admin **Simpul Negeri**
(shell sidebar inset, breadcrumb, stat cards, tabel/dialog pola shadcn)
dengan aksen kuning diganti **biru**.

## Fitur

**Bagian 1 — REST API** (`routes/api.php` → `Api\CustomerController`):

| Method & Endpoint | Fungsi |
|---|---|
| `GET /api/customers` | List + pagination (`?page=`, `?per_page=` maks 100), search (`?search=` nama/email/no. HP), filter alamat (`?address=filled\|empty`), sort (`?sort=latest\|oldest\|name`) |
| `POST /api/customers` | Tambah customer |
| `GET /api/customers/{id}` | Detail satu customer (`404` bila tidak ada) |
| `PUT /api/customers/{id}` | Update customer |
| `DELETE /api/customers/{id}` | Hapus customer |

Validasi input: `name` wajib · `email` wajib, format email, unique ·
`phone_number` wajib · `address` opsional. Gagal validasi → `422`
dengan rincian error per field.

**Bagian 2 — Web Admin** (React SPA, `resources/js/`):

| Halaman | Fitur |
|---|---|
| `/` Dashboard | Stat cards (total customer, baru 7 hari, alamat terisi) + tabel customer terbaru |
| `/customers` List | Tabel + pagination + search + filter alamat & urutan + hapus via dialog konfirmasi |
| `/customers/create` | Form tambah, error 422 API tampil per field |
| `/customers/:id` | Detail customer |
| `/customers/:id/edit` | Form edit, terisi otomatis dari API |

## Cara Setup (dari clone baru)

Syarat: **PHP >= 8.2** (ekstensi `pdo_mysql`), **Composer**, **MySQL**, **Node.js + npm**.

```bash
git clone https://github.com/labibnaufl/nesta-indo-Customer-Management-.git
cd nesta-indo-Customer-Management-

# 1. Dependensi PHP + file env (env tidak ikut ter-commit, buat dari contoh)
composer install
cp .env.example .env
php artisan key:generate

# 2. Database MySQL (sesuaikan DB_USERNAME/DB_PASSWORD di .env bila perlu)
mysql -u root -e "CREATE DATABASE customer_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed
# seed mengisi: 1 user demo + 15 customer contoh (untuk mencoba pagination & filter)

# 3. Asset frontend
npm install
npm run build        # sekali saja; atau: npm run dev selama development

# 4. Jalankan
php artisan serve    # buka http://localhost:8000/
```

Isi `.env` yang perlu diperhatikan:

```
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=customer_management
DB_USERNAME=root
DB_PASSWORD=
```

## Contoh Request API

```bash
# list (paginasi + search + filter + sort)
curl "http://localhost:8000/api/customers?page=1&per_page=10&search=budi&address=filled&sort=name" \
  -H "Accept: application/json"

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

## Struktur Project (penting)

| Path | Keterangan |
|---|---|
| `app/Http/Controllers/Api/CustomerController.php` | CRUD REST API + validasi |
| `app/Models/Customer.php` | Model + `$fillable` |
| `database/migrations/*_create_customers_table.php` | Skema tabel `customers` |
| `database/factories/CustomerFactory.php`, `seeders/CustomerSeeder.php` | Data contoh |
| `routes/api.php` | Route API (`api.customers.*`) |
| `routes/web.php` | Catch-all `/` & `/customers{any?}` → entry React |
| `resources/views/app.blade.php` | Satu-satunya view: entry React SPA |
| `resources/js/App.jsx` | Router (Dashboard, Index, Form, Show) |
| `resources/js/components/AdminLayout.jsx` | Shell admin: sidebar + header breadcrumb |
| `resources/js/components/ui.jsx` | Komponen reusable: Button, Card, Table, Input, Select, Modal, StatCard, dsb |
| `resources/js/pages/` | `Dashboard.jsx`, `CustomersIndex.jsx`, `CustomerForm.jsx`, `CustomerShow.jsx` |
| `resources/js/lib/api.js` | Client `fetch()` ke REST API |

> Catatan arsitektur: tidak ada controller/query web ke database — seluruh halaman
> React mengambil & mengirim data lewat `GET/POST/PUT/DELETE /api/customers`.
