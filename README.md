<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Integrasi NEO Feeder

Jalankan migrasi database dengan `php artisan migrate`, lalu buka menu Admin **Konfigurasi API** untuk mengatur endpoint, kredensial, timeout, dan ukuran halaman. Kredensial yang dimasukkan melalui halaman ini disimpan terenkripsi menggunakan `APP_KEY`; kolom password sengaja selalu kosong dan nilai yang sudah tersimpan tetap dipakai bila dibiarkan kosong. Konfigurasi `NEO_FEEDER_*` di `.env` tetap dapat dipakai sebagai nilai fallback.

Koneksi HTTP tanpa enkripsi diblokir secara default. Admin dapat mengizinkannya melalui opsi **Izinkan koneksi HTTP tanpa enkripsi** pada Konfigurasi API, termasuk untuk endpoint ber-IP publik. HTTP tidak mengenkripsi username, password, token, maupun data dan memungkinkan penyadapan atau perubahan lalu lintas; gunakan HTTPS bila tersedia dan aktifkan HTTP hanya setelah memahami risikonya. Sinkronisasi mahasiswa, dosen, dan program studi tersedia terpisah dari masing-masing menu Data Master; mahasiswa memerlukan kode program studi yang sudah ada di SIBIMO.

## Webhook notifikasi aplikasi mobile

SIBIMO mengirim notifikasi ke backend perpustakaan melalui POST HTTPS; backend perpustakaan bertanggung jawab meneruskan notifikasi ke FCM dan aplikasi mobile. Isi `PERPUS_WEBHOOK_URL`, `PERPUS_WEBHOOK_TOKEN` (Bearer token), dan opsional `PERPUS_WEBHOOK_TIMEOUT` pada environment aplikasi sebelum mengaktifkan pengiriman. Kredensial token tidak disimpan di kode atau dikirim ke log.

Body JSON berisi `user_identifier`, `title`, `body`, `type`, `url`, `metadata`, `username`, dan `timestamp`. Identitas penerima dipakai untuk `user_identifier` dan `username`: NIM untuk mahasiswa, email untuk dosen/pegawai. `timestamp` dikirim dalam format ISO 8601. Admin dapat melihat status, URL, timeout, field, dan daftar event pada menu **Parameter API Keluar**; token tidak ditampilkan.

```json
{
  "user_identifier": "20260001",
  "title": "Bimbingan TA baru",
  "body": "Mahasiswa mengirimkan bimbingan TA untuk ditinjau.",
  "type": "bimbingan.ta.submitted",
  "url": "https://sibimo.example.test/dospem/bimbingan-ta",
  "metadata": {
    "bimbingan_id": 123,
    "nim": "20260001"
  },
  "username": "20260001",
  "timestamp": "2026-11-26T19:25:00+07:00"
}
```

Event mencakup `pengajuan.ta|pkl.submitted|approved|rejected`, `bimbingan.ta|pkl.submitted|reviewed`, dan `sidang.scheduled`. `metadata` berisi konteks event seperti ID, status, dan peran penerima.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
