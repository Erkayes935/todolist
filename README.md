# Todolist App (Laravel 12)

Aplikasi todolist sederhana berbasis Laravel + Breeze authentication.

## Fitur

- Login, register, logout (Laravel Breeze)
- CRUD todo:
- Create todo
- List todo (pagination 5 item per halaman)
- View detail todo
- Edit todo
- Delete todo
- Toggle status selesai/belum selesai
- Filter list todo berdasarkan status:
- Semua
- Completed
- Pending

## Stack

- PHP `^8.2`
- Laravel `^12`
- Laravel Breeze `^2.3`
- Blade
- Vite + Tailwind CSS

## Struktur Data Todo

Tabel `todos` (migration: `database/migrations/2026_03_05_031216_create_todos_table.php`):

- `id`
- `title` (string, wajib)
- `description` (text, nullable)
- `is_completed` (boolean, default `false`)
- `due_date` (timestamp, nullable)
- `user_id` (foreign key ke `users`, cascade delete)
- `created_at`, `updated_at`

## Validasi

Create todo menggunakan `StoreTodoRequest`:

- `title`: required, max 255
- `description`: nullable
- `due_date`: nullable, date
- `is_completed`: nullable, boolean

Update todo memakai validasi inline di `TodoController@update` dengan aturan yang sama.

## Route Utama

Semua route todo ada di middleware `auth`:

- `Route::resource('todos', TodoController::class)`
- `PATCH /todos/{id}/complete` untuk toggle status

Route dashboard memakai `auth` + `verified`.

## Setup Project

1. Install dependency backend:

```bash
composer install
```

2. Copy env:

```bash
cp .env.example .env
```

PowerShell:

```powershell
Copy-Item .env.example .env
```

3. Generate app key:

```bash
php artisan key:generate
```

4. Atur koneksi database di `.env`.

5. Jalankan migration:

```bash
php artisan migrate
```

6. Install dependency frontend:

```bash
npm install
```

7. Jalankan aplikasi (opsi 1, terpisah):

```bash
php artisan serve
npm run dev
```

Atau (opsi 2, sekaligus):

```bash
composer run dev
```

## Flow Penggunaan

1. Register/login.
2. Buka menu todo.
3. Tambah todo baru.
4. Kelola todo dari list (complete, edit, view, delete).
5. Gunakan filter completed/pending dari halaman index.

## Testing

Jalankan test:

```bash
php artisan test
```

## Catatan Implementasi Saat Ini

- Saat create, `user_id` diisi dari user login (`Auth::id()`).
- List todo (`TodoController@index`) saat ini belum difilter per user, jadi secara kode masih mengambil semua data todo.
- Pagination di index: 5 item per halaman.
