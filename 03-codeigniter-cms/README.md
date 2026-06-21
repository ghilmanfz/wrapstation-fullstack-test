# Soal 3 · CodeIgniter — CMS Pembelian Produk

Content Management System sederhana yang dibangun dengan **CodeIgniter 4** untuk
mensimulasikan proses pembelian produk. Sesuai ketentuan, **tanpa autentikasi** —
fokus pada **CRUD** yang rapi dan sedikit logika bisnis (manajemen stok).

| Ketentuan | Cara dipenuhi |
|---|---|
| Framework: CodeIgniter (3 atau 4) | **CodeIgniter 4.7** |
| Database migration *atau* dump `.sql` | **Keduanya** — migration Spark *dan* `database/wrapstation_cms.sql` |
| Tanpa login/registrasi, tetapi CRUD penuh | CRUD pada Customer, Produk, Pembelian |
| Skema sederhana dan logis | 4 tabel (`users`, `products`, `transactions`, `transaction_items`) dengan foreign key |
| Berjalan di localhost | `php spark serve` → `http://localhost:8080` |

## Fitur

- **Produk** — CRUD penuh (nama, stok, harga).
- **Customer** (`users`) — CRUD penuh.
- **Pembelian** — CRUD penuh dengan nomor transaksi (`TRX-000123`). Satu pembelian
  bisa berisi **banyak produk berbeda** (line item). Setiap simpan:
  - memvalidasi customer, metode pembayaran, dan ketersediaan **stok**;
  - menulis header transaksi **dan** item-nya, mengurangi stok tiap produk;
  - semuanya dibungkus **DB transaction** agar stok tidak pernah melenceng.
  - **Edit** pembelian (tambah / hapus / ubah produk) mengembalikan stok lama lalu
    menerapkan ulang baris baru; **Cancel** mengembalikan semua stok.
- **Dropdown searchable** (Tom Select) untuk memilih customer dan produk.
- **DataTables** di setiap daftar — search box, pagination, sort klik-header.
- **Semua konfirmasi/peringatan dari aplikasi** — modal Bootstrap menggantikan
  `confirm()` browser, dan validasi dilakukan di sisi server (tanpa popup browser bawaan).
- **Dashboard** — total, pembelian terbaru, dan daftar stok menipis.
- **UI bertema** — font Poppins dengan palet navy + hijau.

## Tech stack

CodeIgniter 4.7 · PHP 8.4 · MySQL · Bootstrap 5, Tom Select, jQuery DataTables (via CDN).
Butuh PHP 8.1+ dengan ekstensi `intl` dan `mysqli`.

## Skema database

Sebuah pembelian adalah header (`transactions`) dengan banyak line item
(`transaction_items`), sehingga satu transaksi bisa memuat beberapa produk berbeda.

```
users              transactions             transaction_items        products
──────────         ──────────────────       ───────────────────      ────────────
user_id (PK)◄──┐   transaction_id (PK)◄──┐  item_id        (PK)  ┌──► product_id (PK)
name           └── user_id        (FK)   └─ transaction_id (FK)   │   product_name
created_at         payment_method           product_id     (FK)──┘   qty_in_stock
updated_at         created_at               qty                      price
                   updated_at               created_at               created_at
                                            updated_at               updated_at
```

Foreign key (semua `ON DELETE CASCADE`): `transactions.user_id → users`,
`transaction_items.transaction_id → transactions`, `transaction_items.product_id → products`.

## Setup

Butuh PHP 8.1+ (dengan `intl`), Composer, dan server MySQL yang berjalan.

```bash
composer install
```

Buat konfigurasi lokal dari template lalu isi blok database:

```bash
cp env .env
```

```ini
# .env
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''

database.default.hostname = 127.0.0.1
database.default.database = wrapstation_cms
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Lalu buat skema dan data. **Pilih salah satu** dari dua opsi:

**Opsi A — Migration (disarankan):**
```bash
php spark db:create wrapstation_cms      # buat database kosong
php spark migrate                        # bangun tabel
php spark db:seed DatabaseSeeder         # isi contoh customer + produk
```

**Opsi B — Dump SQL:**
Import `database/wrapstation_cms.sql` ke MySQL (sekaligus membuat database, tabel,
dan data contoh), misalnya:
```bash
mysql -u root < database/wrapstation_cms.sql
```

Terakhir, jalankan dev server:

```bash
php spark serve         # http://localhost:8080
```

## Cara kerja (arsitektur)

**MVC** standar CodeIgniter:

- **Model** (`app/Models/`) — `UserModel`, `ProductModel`, `TransactionModel`,
  `TransactionItemModel`. Mendefinisikan tabel, allowed field, dan aturan validasi;
  `TransactionModel::listWithSummary()` melakukan join customer, menghitung jumlah
  line item, dan menjumlahkan grand total untuk daftar.
- **Controller** (`app/Controllers/`) — `Dashboard`, `Products`, `Users`, `Purchases`.
  Controller ringkas: validasi input, panggil model, redirect dengan flash message.
- **View** (`app/Views/`) — layout Bootstrap bersama (`layout/main.php`) yang di-extend
  tiap halaman lewat view section CodeIgniter.
- **Routes** (`app/Config/Routes.php`) — route GET/POST eksplisit (auto-routing mati).

Logika bisnis inti ada di `Purchases` (multi-item, atomic):

```php
// create: validasi stok tiap item, lalu insert header + item + kurangi stok
$db->transStart();
$txnId = $transactions->insert(['user_id' => $userId, 'payment_method' => $payment]);
foreach ($items as $productId => $qty) {       // $items = [product_id => total_qty]
    $itemModel->insert(['transaction_id' => $txnId, 'product_id' => $productId, 'qty' => $qty]);
    // ...kurangi stok produk tersebut
}
$db->transComplete();
```

Edit memakai pendekatan **restore-then-reapply**: kembalikan stok yang dipegang item
lama, validasi set baru, lalu hapus item lama dan terapkan yang baru — semua dalam satu
DB transaction, sehingga stok tidak pernah melenceng.

## Routes

| Method | Route | Aksi |
|--------|-------|--------|
| GET | `/` | Dashboard |
| GET/POST | `/products`, `/products/new`, `/products/{id}`, `/products/{id}/delete` | CRUD Produk |
| GET/POST | `/users`, `/users/new`, `/users/{id}`, `/users/{id}/delete` | CRUD Customer |
| GET/POST | `/purchases`, `/purchases/new`, `/purchases/{id}` (lihat), `/purchases/{id}/edit`, `/purchases/{id}/delete` | Pembelian (multi-item) |

> `vendor/` dan `.env` sengaja **tidak** di-commit (praktik standar) — jalankan
> `composer install` dan buat `.env` seperti di atas.
