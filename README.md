# Katalog Kosmetik API

REST API Katalog Kosmetik dengan Laravel dan Laravel Sanctum.
Tugas Pemrograman Web Lanjutan, Teknik Informatika, Politeknik Palcomtech.

Dibuat oleh: **Bunga Amelia**

## Tentang Proyek
API untuk mengelola data kosmetik (CRUD) dengan autentikasi token Laravel Sanctum.
Halaman utama (`/`) menampilkan katalog produk Wardah sebagai pelengkap tampilan.

## Atribut Resource `cosmetics`
| Field | Tipe | Validasi |
| --- | --- | --- |
| name | string | required, max 100 |
| brand | string | required, max 100 |
| price | decimal(12,2) | required, numeric, min 0 |
| image | string | nullable, max 255 |

## Teknologi
- Laravel (PHP) dengan Laravel Herd
- Laravel Sanctum (autentikasi token)
- SQLite
- Pengujian: Thunder Client

## Cara Menjalankan
```bash
git clone https://github.com/bungaamelia-pixel/pwl-katalog-kosmetik.git
cd pwl-katalog-kosmetik
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```
Letakkan folder project di dalam folder Herd, lalu buka `http://pwl-katalog-kosmetik.test`.
Semua request API wajib memakai header `Accept: application/json`.

## Daftar Endpoint
| Method | Endpoint | Akses |
| --- | --- | --- |
| POST | /api/register | Public |
| POST | /api/login | Public |
| GET | /api/profile | Protected |
| POST | /api/logout | Protected |
| GET | /api/cosmetics | Public |
| GET | /api/cosmetics/{id} | Public |
| POST | /api/cosmetics | Protected |
| PUT | /api/cosmetics/{id} | Protected |
| PATCH | /api/cosmetics/{id} | Protected |
| DELETE | /api/cosmetics/{id} | Protected |

Endpoint Protected memakai header `Authorization: Bearer <token>`.

## Contoh Request dan Response

**Register** `POST /api/register`
```json
{ "name": "Bunga Amelia", "email": "bunga@example.com", "password": "password123" }
```
Response `201`:
```json
{ "message": "Registrasi berhasil.", "user": { "id": 1 }, "token": "1|abc..." }
```

**Login** `POST /api/login` memberi status `200` dan `token`. Password salah memberi `401`.

**Tambah kosmetik** `POST /api/cosmetics` dengan Bearer token
```json
{ "name": "Matte Foundation", "brand": "Make Over", "price": 165000 }
```
Response `201`:
```json
{ "data": { "id": 7, "name": "Matte Foundation", "brand": "Make Over", "price": 165000, "image": null } }
```

**Data tidak valid** memberi status `422`:
```json
{ "message": "Nama kosmetik wajib diisi.", "errors": { "name": ["Nama kosmetik wajib diisi."] } }
```

## Hasil Pengujian
Screenshot bukti pengujian ada di folder [`screenshot/`](screenshot).

| No | Skenario | Status |
| --- | --- | --- |
| 1 | Registrasi berhasil | 201 |
| 2 | Registrasi email duplikat | 422 |
| 3 | Login berhasil | 200 |
| 4 | Login password salah | 401 |
| 5 | Tampilkan seluruh data | 200 |
| 6 | Tampilkan detail data | 200 |
| 7 | Tambah data tanpa token | 401 |
| 8 | Tambah data dengan token | 201 |
| 9 | Tambah data tidak valid | 422 |
| 10 | Update seluruh data (PUT) | 200 |
| 11 | Update sebagian data (PATCH) | 200 |
| 12 | ID tidak tersedia | 404 |
| 13 | Hapus data | 204 |
| 14 | Akses data yang sudah dihapus | 404 |
| 15 | Profile dengan token valid | 200 |
| 16 | Profile dengan token palsu | 401 |
| 17 | Logout | 200 |
| 18 | Profile setelah logout | 401 |

## Keamanan
File `.env`, password, dan token asli tidak disertakan di repository.