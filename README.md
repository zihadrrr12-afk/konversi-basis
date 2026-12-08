# Konversi Basis Bilangan (PHP)

Program CLI untuk mengonversi bilangan antar basis: **Desimal, Biner, Oktal, dan Heksadesimal**.
Bisa dari basis mana pun ke semua basis lainnya (termasuk sebaliknya).

## Cara menjalankan

Pastikan PHP terpasang (sudah termasuk di XAMPP).

```
php konversi.php
```

Kalau pakai XAMPP dan `php` belum dikenali, jalankan dari `C:\xampp\php\php.exe konversi.php`.

## Contoh

```
Pilih basis asal (0-4): 1
Masukkan bilangan Desimal: 255

Hasil konversi dari Desimal (255):
  Desimal       : 255
  Biner         : 11111111
  Oktal         : 377
  Heksadesimal  : FF
```

## Fitur
- Konversi dari 4 basis ke 4 basis
- Validasi input (digit harus sesuai basis)
- Mendukung bilangan bulat non-negatif
- Konversi dihitung manual: pembagian berulang (desimal ke basis lain) dan perkalian bertingkat (basis lain ke desimal), tanpa fungsi bawaan seperti base_convert
