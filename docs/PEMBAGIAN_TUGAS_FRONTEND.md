# Pembagian Tugas Frontend — VannStore (Flutter)

Aplikasi Flutter untuk 3 peran: **pembeli**, **penjual**, **admin**. Semua data dari backend `vannstore-api` (`/api/v1`).

**Repo frontend:** https://github.com/adnandwikurgaming/vannstore-app (branch default `develop`). Fondasi (tema, model, `ApiClient`, widget bersama) serta layar Adnan sudah ada di `develop`; branch tiap anggota sudah dibuat dari situ.

**Desain Figma:** https://www.figma.com/design/G08GWHSNlc30kqP3bJ70kR/vannstore?node-id=56-133
Halaman **"✦ Redesign v2"**. Nama frame di Figma = nama layar di dokumen ini (misal `09 · Checkout`). Komponen (Button, Input, ProductCard, dst.) dan ikon ada di bawah deretan layar.

---

## 1. Ringkasan pembagian

### Siapa mengerjakan apa

| | **Vania** | **Febriani** | **Adnan** | **Meily** |
|---|---|---|---|---|
| **Bagian** | Fondasi + akun | Katalog | Belanja, pesanan + admin | Penjual |
| **Layar** | 01 Welcome<br>02 Daftar Pembeli<br>03 Daftar Penjual<br>04 Masuk<br>Profil | 05 Beranda<br>06 Jelajah<br>07 Detail Produk | 08 Keranjang<br>09 Checkout<br>10 Pesanan Saya<br>11 Detail Pesanan<br>A1 Kelola Kategori<br>A2 Moderasi Produk<br>A3 Konfirmasi Nonaktifkan | S1 Ringkasan Toko<br>S2 Produk Saya<br>S3 Tambah/Edit Produk<br>S4 Pesanan Masuk |
| **Jumlah layar** | 5 + fondasi | 3 | 7 | 4 |
| **Branch** | `feature/fe-auth` | `feature/fe-catalog` | `feature/fe-cart-order` | `feature/fe-seller` |
| **Di-review oleh** | Adnan | Vania | Meily | Febriani |
| **Detail tugas** | [bagian 3](#3-vania--fondasi-akun-profil) | [bagian 4](#4-febriani--katalog) | [bagian 5](#5-adnan--keranjang-checkout-pesanan-admin) | [bagian 6](#6-meily--penjual) |

**Fondasi** = hal yang dipakai semua orang: tema warna/font, tombol, input, kartu produk, koneksi ke API, dan penanganan error.

### Kenapa dibagi begini
| Nama | Alasan |
|---|---|
| Vania | Paling paham Flutter. Fondasinya dipakai semua anggota, jadi harus selesai **paling dulu** |
| Febriani | Porsi paling ringan (3 layar) supaya bisa fokus belajar Flutter. Katalog hanya menampilkan data (GET), tidak ada form atau alur rumit |
| Adnan | Paling paham API (17 commit backend): yang membuat `OrderService` dan endpoint admin, jadi layar admin ikut ke dia |
| Meily | Alur penjual (status pesanan, stok) sama dengan skenario uji yang dia pahami sebagai QA |

### Urutannya
Deadline **besok**, jadwal per jam ada di bagian 8.
1. **Vania** menyelesaikan fondasi malam ini (2–3 jam) dan merge ke `develop`.
2. Sambil menunggu, yang lain menyiapkan emulator + backend dan mencoba endpoint di Postman.
3. Setelah fondasi masuk, semua langsung membuat layar yang tersambung ke API (tanpa data dummy).

---

## 2. Kesepakatan teknis (semua anggota)

| Hal | Pilihan |
|---|---|
| State management | `provider` |
| HTTP | `dio` |
| Simpan token | `flutter_secure_storage` |
| Simpan keranjang | `shared_preferences` (JSON) |
| Routing | `go_router` |
| Upload foto | `image_picker` + `dio` `FormData` |
| Format rupiah | `intl` → `NumberFormat.currency(locale: 'id', symbol: 'Rp ', decimalDigits: 0)` |
| Font | `google_fonts`: **Fraunces** (judul/logo), **Plus Jakarta Sans** (teks UI) |

Base URL:
- Emulator Android: `http://10.0.2.2:8000/api/v1`
- HP fisik: `http://<IP-laptop>:8000/api/v1` (jalankan `php artisan serve --host=0.0.0.0`)

Header wajib di semua request: `Accept: application/json`, plus `Authorization: Bearer <token>` setelah login.

### Struktur folder
```
lib/
  core/
    api/api_client.dart        # dio + interceptor token + base URL      (Vania)
    api/api_exception.dart     # ubah galat {"message","errors"} jadi exception  (Vania)
    storage/token_storage.dart                                           (Vania)
    theme/app_colors.dart      # token warna dari Figma                  (Vania)
    theme/app_text.dart        # text style dari Figma                   (Vania)
    router.dart                # route + redirect per role               (Vania)
  models/                      # User, Category, Product, Seller, Order, OrderItem  (Vania)
  shared/widgets/              # VsButton, VsInput, ProductCard, CategoryItem,
                               # StatusPill, OrderTracker, VsBottomNav,
                               # LoadingView, ErrorView, EmptyView      (Vania)
  features/
    auth/      (Vania)     profile/  (Vania)
    catalog/   (Febriani)
    cart/      (Adnan)     checkout/ (Adnan)    orders/ (Adnan)    admin/ (Adnan)
    seller/    (Meily)
```
**Aturan:** jangan bikin ulang widget/model yang sudah ada di `shared/` atau `models/`. Kalau butuh variasi, tambahkan parameter lalu kabari Vania di PR.

### Token desain (dari Figma → `app_colors.dart`)
| Token | Hex | Dipakai untuk |
|---|---|---|
| `bg` | `#FAF6F2` | latar layar |
| `surface` | `#FFFFFF` | kartu, navbar |
| `ink` | `#2B2224` | teks utama |
| `ink2` | `#6B5F61` | teks sekunder |
| `muted` | `#A39798` | placeholder, ikon nonaktif |
| `line` | `#EDE3DE` | border, garis |
| `rose` | `#B35C6C` | tombol utama |
| `roseDeep` | `#8E4453` | harga, link |
| `roseSoft` | `#F7E9EA` | latar chip/badge |
| `roseTint` | `#FBF3F2` | placeholder foto |
| `gold` / `goldSoft` | `#B08A5B` / `#F5EDE2` | peringatan stok |
| `success` / `successSoft` | `#4F7A5A` / `#E7F0E9` | tersedia, selesai |

Radius: kartu 20–22, input/tombol 14–16, chip 999. Padding layar 24.

### Status pesanan (satu sumber: `StatusPill`)
| `status` | Label (`status_label`) | Warna latar / teks | Ikon |
|---|---|---|---|
| `menunggu_konfirmasi` | Menunggu Konfirmasi | `goldSoft` / `gold` | jam |
| `diproses` | Diproses | `roseSoft` / `roseDeep` | paket |
| `dikirim` | Dikirim | `ink` / `surface` | truk |
| `selesai` | Selesai | `successSoft` / `success` | centang |
| `dibatalkan` | Dibatalkan | `line` / `ink2` | silang |

### Penanganan galat (satu tempat, di `api_exception.dart`)
| Kode | Tampilan |
|---|---|
| 401 | Hapus token → arahkan ke `04 · Masuk` |
| 403 | Snackbar `message` |
| 404 | `ErrorView` "Data tidak ditemukan" |
| 409 | Tampilkan `errors[...]` di item yang bermasalah (lihat `09 · Checkout`) |
| 422 | Tampilkan `errors[field]` di bawah input terkait |
| 429 | "Terlalu banyak percobaan, coba lagi 1 menit" |

---

## 3. Vania — Fondasi, Akun, Profil

### Tahap 1: fondasi (target selesai **paling awal**, PR pertama)
- [ ] `flutter create`, pasang paket di bagian 2, struktur folder
- [ ] `ApiClient` (dio): base URL, header `Accept`, interceptor tambah `Bearer` token, interceptor 401 → logout
- [ ] `ApiException`: baca `message` dan `errors` dari respons galat
- [ ] Model + `fromJson` sesuai Resource backend (lihat bagian 7)
- [ ] Tema: `app_colors.dart`, `app_text.dart` (Fraunces + Plus Jakarta Sans)
- [ ] Widget bersama: `VsButton` (primary/secondary/soft), `VsInput` (label, ikon, toggle mata), `ProductCard`, `CategoryItem`, `StatusPill`, `OrderTracker`, `VsBottomNav`, `LoadingView`, `ErrorView`, `EmptyView`
- [ ] `formatRupiah()` helper

### Tahap 2: auth & routing
| Layar | Endpoint | Catatan |
|---|---|---|
| `01 · Welcome` | – | Tampil kalau belum ada token |
| `02 · Daftar — Pembeli` | `POST /register` | `role: pembeli` |
| `03 · Daftar — Penjual` | `POST /register` | `role: penjual`, kolom **`store_name` wajib** (muncul saat kartu Penjual dipilih) |
| `04 · Masuk` | `POST /login` | Simpan `token` + `user`; tampilkan galat 401/429 di kotak merah |
| Profil *(belum ada di Figma, ikuti gaya kartu yang sama)* | `GET /user`, `POST /logout` | Nama, email, peran, nama toko (penjual), tombol **Keluar** |

- [ ] Router redirect berdasarkan `user.role`: `pembeli` → `05 · Beranda`, `penjual` → `S1 · Ringkasan Toko`, `admin` → `A1 · Kelola Kategori`
- [ ] Bottom nav per peran (pembeli 5 tab, penjual 4 tab, admin 3 tab, lihat Figma)

---

## 4. Febriani — Katalog

| Layar | Endpoint | Catatan |
|---|---|---|
| `05 · Beranda` | `GET /categories`, `GET /recommendations` | Sapaan pakai nama user, banner statis, baris kategori bisa digeser, kartu rekomendasi geser horizontal |
| `06 · Jelajah` | `GET /products?q=&category_id=&page=` | Pencarian dengan debounce ±400 ms, chip kategori, grid 2 kolom, **infinite scroll** (paginate 15) |
| `07 · Detail Produk` | `GET /products/{id}` | Backend otomatis mencatat `ProductView` (sumber rekomendasi). Stepper qty maks = `stock`. Tombol **Tambah ke keranjang** memanggil `CartProvider.add()` buatan Adnan |

- [ ] Badge kartu: `stock == 0` → **HABIS** (harga abu, tombol nonaktif), `stock <= 2` → **SISA n**
- [ ] Ikon kategori dipetakan dari `slug`: `rajutan`→benang, `anyaman`→keranjang, `kerajinan-kayu`→kayu, `perhiasan`→permata, `lukisan`→palet, lainnya→grid. Label "Kerajinan Kayu" boleh disingkat **"Kayu"** di baris Beranda
- [ ] `photo_url` bisa `null` → tampilkan placeholder `roseTint` + ikon gambar (seperti di Figma)
- [ ] State: loading, kosong ("Produk tidak ditemukan"), galat
- [ ] Ikon keranjang di header menampilkan badge jumlah item dari `CartProvider`

---

## 5. Adnan — Keranjang, Checkout, Pesanan, Admin

| Layar | Endpoint | Catatan |
|---|---|---|
| `08 · Keranjang` | – (lokal) | Disimpan di `shared_preferences`. **Dikelompokkan per toko** (`seller.store_name`), info "dibuat pesanan terpisah", qty tidak boleh melebihi `stock`, hapus item |
| `09 · Checkout` | `POST /orders` | Body: `items[{product_id, qty}]`, `shipping_address` (wajib), `notes` (opsional). Respons 201 = **array pesanan** (satu per toko). Galat **409**: tandai item sesuai `errors["items.N.qty"]`. Sukses → kosongkan keranjang → ke `10 · Pesanan Saya` |
| `10 · Pesanan Saya` | `GET /orders/me` | Filter status di sisi aplikasi, `StatusPill`, tracker untuk yang `dikirim`, tarik untuk refresh |
| `11 · Detail Pesanan` | `GET /orders/{id}` | Tracker 4 tahap, daftar item (`product_name`, `qty`, `price`, `subtotal`), total, alamat, catatan |

Kontrak yang dipakai Febriani di Detail Produk (buat paling awal, boleh di-PR terpisah):
```dart
class CartProvider extends ChangeNotifier {
  List<CartItem> get items;
  int get totalQty;
  int get total;
  Map<Seller, List<CartItem>> get groupedBySeller;
  void add(Product p, {int qty = 1});
  void updateQty(int productId, int qty);
  void remove(int productId);
  void clear();
}
```

- [ ] `OrderTracker`: `menunggu_konfirmasi`=0, `diproses`=1, `dikirim`=2, `selesai`=3; `dibatalkan` tidak pakai tracker, cukup pill
- [ ] Tanggal `created_at` diformat `3 Des 2026, 10.24` (`intl`, locale `id`)

### Admin (setelah keranjang & pesanan jalan)
| Layar | Endpoint | Catatan |
|---|---|---|
| `A1 · Kelola Kategori` | `GET /admin/categories`, `POST /admin/categories` | Galat 422 di bawah input; tidak ada hapus |
| `A2 · Moderasi Produk` | `GET /products?q=` | Admin belum punya endpoint daftar produk sendiri, jadi pakai katalog |
| `A3 · Konfirmasi Nonaktifkan` | `PATCH /admin/products/{id}/deactivate` | Bottom sheet konfirmasi, refresh daftar setelah sukses |

---

## 6. Meily — Penjual

| Layar | Endpoint | Catatan |
|---|---|---|
| `S1 · Ringkasan Toko` | `GET /seller/orders`, `GET /seller/products` | Angka dihitung di aplikasi: menunggu, diproses, produk aktif, stok ≤ 2. Daftar "Perlu dikonfirmasi" + tombol aksi |
| `S2 · Produk Saya` | `GET /seller/products`, `PATCH /seller/products/{id}` | Toggle = `is_active` (tidak ada hapus permanen). Nonaktif tampil pudar. Badge stok menipis |
| `S3 · Tambah / Edit Produk` | `POST /seller/products`, `PATCH /seller/products/{id}`, `PATCH /seller/products/{id}/stock`, `GET /categories` | `multipart/form-data` untuk foto. Dropdown kategori. Galat 422 di bawah field. Mode edit mengisi form dari data produk |
| `S4 · Pesanan Masuk` | `GET /seller/orders?status=`, `PATCH /seller/orders/{id}/status` | Tombol aksi **dibuat dari `allowed_next_status`**: `diproses`→"Proses pesanan", `dikirim`→"Tandai dikirim", `selesai`→"Tandai selesai", `dibatalkan`→"Batalkan" (minta konfirmasi). Tampilkan nama & HP pembeli, alamat |

- [ ] Galat 422 transisi status → snackbar `message`, lalu refresh pesanan
- [ ] Setelah ubah status/produk, refresh daftar dan angka di S1

---

## 7. Model data (dari API Resource backend)

```
User        { id, name, email, role, store_name?, phone? }
Category    { id, name, slug }
Seller      { id, name, store_name }
Product     { id, name, description, price, stock, is_available, is_active,
              photo_url?, category: Category, seller: Seller, created_at }
OrderItem   { product_id, product_name, price, qty, subtotal }
Order       { id, code, status, status_label, allowed_next_status: [String],
              total, shipping_address, notes?, seller: Seller,
              buyer?: { id, name, phone }, items: [OrderItem],
              created_at, updated_at }
```
Daftar produk dipaginasi: data di `data`, info halaman di `meta`/`links`.

### Data dummy (sebelum API siap) — sama dengan seeder
Akun (password `password`): `andi@vannstore.test` (pembeli), `rina@vannstore.test` (penjual "Rajut Rina"), `bagas@vannstore.test` (penjual "Kayu Bagas Workshop"), `admin@vannstore.test`.
Produk uji: **Gelang Manik Etnik** stok 1 (uji stok terakhir/409), **Miniatur Vespa Kayu** stok 0 (uji HABIS).

---

## 8. Urutan kerja & merge

Deadline: **besok (Senin, 7 Des 2026)**. Tidak ada data dummy, semua langsung ke API (backend sudah jadi).

| Jam | Vania | Febriani | Adnan | Meily |
|---|---|---|---|---|
| **Malam ini** (2–3 jam) | `flutter create`, tema, model, `ApiClient`, widget dasar → **merge ke `develop`** | Siapkan HP/emulator, jalankan backend, coba endpoint di Postman | `CartProvider` + `CartItem` → PR kecil | Siapkan HP/emulator, jalankan backend, coba endpoint di Postman |
| **Malam ini** (lanjut) | `fe-auth`: login, daftar, simpan token, redirect per role | 05 Beranda, 06 Jelajah | 08 Keranjang, 09 Checkout | S1 Ringkasan, S2 Produk Saya |
| **Besok pagi** | Profil, bantu review | 07 Detail Produk (pakai `CartProvider`) | 10 Pesanan Saya, 11 Detail, lalu A1–A3 | S3 Tambah/Edit, S4 Pesanan Masuk |
| **Besok siang** | Merge semua ke `develop` | Fix bug | Fix bug | Uji alur lengkap (QA) |

Uji alur lengkap: daftar → belanja → checkout → penjual proses → dikirim → selesai, lalu `develop` → `main`.

**Kalau waktu mepet, yang boleh dipotong (urutan):** A2/A3 moderasi → Profil → S1 Ringkasan → infinite scroll (pakai halaman 1 saja).

Aturan Git sama dengan backend: branch dari `develop`, Conventional Commits (`feat(catalog): ...`), **setiap PR di-review 1 anggota lain**.

Checklist review PR frontend:
- [ ] Sesuai layar Figma (jarak, warna, font, ikon)
- [ ] Pakai widget & warna dari `shared/` dan `core/theme`, bukan hardcode
- [ ] Ada state loading, kosong, dan galat
- [ ] Galat API ditampilkan lewat `ApiException`, bukan `print`
- [ ] Endpoint & field sesuai tabel di dokumen ini

---

## 9. Catatan desain yang belum beres
- **Layar Profil** belum ada di Figma (Vania membuatnya mengikuti gaya kartu yang ada).
- **Tracker status** di `10 · Pesanan Saya` dan `11 · Detail Pesanan`: label harus rata tengah di bawah bulatannya. Implementasikan di kode dengan lebar tiap langkah tetap (±64 px) dan teks rata tengah.
- Tidak ada endpoint notifikasi, wishlist, rating, ongkir, atau lupa password, jadi fitur itu **tidak** dibuat.

---

## 10. Tabel kontribusi (diisi untuk laporan)

| Nama | NIM | Peran | Layar | PR |
|---|---|---|---|---|
| Vania Amelia Setya Wijaya | 2330506068 | Fondasi, Akun, Profil | 01–04, Profil | |
| Febriani Dewi Alviah | 2310506010 | Katalog | 05–07 | |
| Adnan Dwi Kurniawan | 2310506002 | Keranjang, Pesanan & Admin | 08–11, A1–A3 | |
| Meily Adennia | 2310506013 | Penjual | S1–S4 | |
