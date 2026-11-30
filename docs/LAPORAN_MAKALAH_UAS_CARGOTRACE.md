# LAPORAN MAKALAH PROYEK AKHIR (UAS)
## MATA KULIAH PEMROGRAMAN WEB 2

**Judul Proyek:**  
**CargoTrace: Global Shipment Visibility & Tracking Platform**

**Disusun Oleh:**  
- **Nama:** Naila Safarina *(Silakan sesuaikan nama & anggota kelompok jika berkelompok)*  
- **NIM:** *(Isi NIM Anda)*  
- **Kelas / Program Studi:** *(Isi Kelas / Program Studi)*  

**Tautan Artefak Proyek:**  
- **Repository GitHub:** [https://github.com/Nailasafarina/CargoTrace](https://github.com/Nailasafarina/CargoTrace)  
- **Live Demo (Vercel Production):** [https://cargo-trace-kappa.vercel.app](https://cargo-trace-kappa.vercel.app)  

---

## BAB I: PENDAHULUAN

### 1.1 Latar Belakang
Dalam rantai pasok dan logistik global (*global supply chain*), pengiriman kargo antarkoridor internasional—seperti rute Asia Tenggara menuju Eropa—sering menghadapi kendala kurangnya visibilitas status perjalanan secara *real-time*. Informasi lokasi kontainer, pembaruan *milestone* perjalanan, keterlambatan (*delay*), hingga kendala operasional di pelabuhan (*operational exceptions* seperti *customs hold* atau kemacetan pelabuhan) sering kali tersebar dan tidak terpusat. Akibatnya, pelanggan (*consignee*) kesulitan memantau posisi kargo mereka, sementara operator logistik kesulitan memprioritaskan penanganan pengiriman yang bermasalah.

Untuk menjawab permasalahan tersebut, dibangun **CargoTrace**, sebuah platform web *Global Shipment Visibility & Tracking* berbasis **Laravel 12** dan **MySQL / SQLite**. CargoTrace dirancang bukan sekadar sebagai situs CRUD biasa, melainkan sebagai aplikasi portofolio *software engineering* yang menerapkan aturan bisnis deterministik (*Finite State Machine*), perhitungan keterlambatan (*ETA & Delay Rule*), manajemen insiden, peta koridor interaktif menggunakan **Leaflet.js**, integrasi API eksternal (**Open-Meteo Weather API** dan **OpenStreetMap Nominatim Geocoding**), serta **REST API** terautentikasi menggunakan **Laravel Sanctum**.

### 1.2 Rumusan Masalah
1. Bagaimana merancang sistem informasi logistik berbasis web yang memisahkan hak akses secara ketat antara *Administrator*, *Logistics Operator*, dan *Customer* di sisi server?
2. Bagaimana mengimplementasikan siklus hidup pengiriman (*shipment lifecycle*) menggunakan *Finite State Machine* (FSM) agar perubahan status berjalan valid dan historis (*append-only*)?
3. Bagaimana mendeteksi keterlambatan pengiriman secara otomatis berdasarkan *delay threshold* serta memvisualisasikan posisi kargo pada peta interaktif beserta data cuaca?
4. Bagaimana menyediakan layanan REST API yang aman, tervalidasi, dan teruji menggunakan *automated testing*?

### 1.3 Tujuan Proyek
1. Membangun aplikasi web **CargoTrace** menggunakan arsitektur *Service Layer* pada Laravel 12 dengan desain basis data relasional 9 tabel yang ternormalisasi.
2. Mengimplementasikan validasi transisi status pengiriman (`CREATED` → `BOOKED` → `PICKED_UP` → `IN_TRANSIT` → `DELIVERED`) di mana status `DELIVERED` bersifat terminal (*immutable*).
3. Mengintegrasikan peta rute pengiriman (Leaflet.js + Esri/OpenStreetMap) dengan layanan eksternal cuaca (Open-Meteo) dan geokoding lokasi (Nominatim).
4. Menguji keandalan dan keamanan sistem melalui **136 *automated tests* (617 *assertions*)** menggunakan PHPUnit serta men-deploy aplikasi secara *live* ke **Vercel Production**.

### 1.4 Ruang Lingkup dan Batasan Sistem
- **Dalam Ruang Lingkup (*In-Scope*):** Manajemen siklus hidup pengiriman (FSM), *tracking timeline* historis, peta rute interaktif, aturan perhitungan ETA & *delay threshold* (24 jam), manajemen *exception* (`CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, dll.), *Role-Based Access Control* (RBAC), *dashboard* analitik Chart.js, *in-app notification*, *audit log* dengan *JSON diff*, 18 *endpoint* REST API, pengujian otomatis PHPUnit, dan *live deployment*.
- **Di Luar Ruang Lingkup (*Out-of-Scope*):** Integrasi langsung dengan perangkat keras transponder GPS/AIS fisik kapal, pembayaran komersial/finansial nyata, dan model prediksi *Machine Learning*.

---

## BAB II: LANDASAN TEORI & TEKNOLOGI YANG DIGUNAKAN

1. **PHP 8.3/8.4 & Laravel 12:** Kerangka kerja *backend* utama yang menyediakan fitur Eloquent ORM, *Form Request Validation*, *Policy Authorization*, *Model Observer*, dan *HTTP Client*.
2. **Service-Layer Architecture:** Pola arsitektur perangkat lunak yang memisahkan logika bisnis (*Domain Services*) dari *HTTP Controller*, sehingga *Controller* tetap ramping (*thin controllers*) dan aturan bisnis dapat digunakan ulang baik oleh antarmuka Web (Blade) maupun REST API.
3. **MySQL 8.0 & SQLite:** Sistem manajemen basis data relasional untuk menyimpan 9 tabel inti dengan dukungan *foreign key constraints*, indeks pencarian, dan tipe data JSON untuk pencatatan *audit trail*.
4. **Blade Templates, Tailwind CSS v4 & Vanilla JavaScript (Fetch API):** Teknologi *frontend* untuk membangun antarmuka pengguna yang responsif di desktop maupun perangkat *mobile* (Android) dengan tema visual *Nex Logistics Berry Pink*.
5. **Leaflet.js & Esri / OpenStreetMap:** Pustaka peta geospasial interaktif untuk memvisualisasikan pelabuhan asal (*origin*), tujuan (*destination*), titik koordinat *waypoint* perjalanan, serta garis polilin rute maritim.
6. **Open-Meteo API & OpenStreetMap Nominatim API:** Dua layanan API eksternal yang diakses melalui *Laravel HTTP Client* (dilengkapi mekanisme *timeout*, *caching*, dan *graceful fallback*) untuk mengambil data telemetri cuaca di koordinat kargo terkini serta konversi nama kota/pelabuhan menjadi koordinat GPS (*latitude/longitude*).
7. **Laravel Sanctum:** Modul autentikasi untuk mengamankan 18 *endpoint* REST API berbasis *Bearer Token* dan sesi web.
8. **Chart.js:** Pustaka visualisasi data untuk menampilkan grafik distribusi status pengiriman, alokasi *carrier*, tingkat keparahan *delay*, dan kategori *exception* secara *real-time* dari basis data.

---

## BAB III: PERANCANGAN & IMPLEMENTASI SISTEM

### 3.1 Arsitektur Sistem (Service-Layer Pattern)
CargoTrace memisahkan penanganan HTTP dari logika bisnis mengikuti alur berikut:

`Browser / API Client` → `Routes & Middleware (auth, role, throttle)` → `Thin Controllers & FormRequests` → `Domain Service Layer` → `Eloquent Models & Observers` → `Database (MySQL / SQLite)`

Tujuh layanan utama pada **Domain Service Layer** (`app/Services/`) meliputi:
1. **`ShipmentService`**: Mengelola pembuatan dan pembaruan pengiriman beserta item muatan kargo (`shipment_items`) di dalam transaksi basis data (`DB::transaction`).
2. **`TrackingService`**: Memvalidasi aturan *Finite State Machine* (FSM) saat penambahan *tracking event* baru dan memperbarui status pengiriman.
3. **`EtaService`**: Menghitung selisih waktu antara *Estimated Arrival (ETA)* dan *Expected Arrival*, serta mengklasifikasikan status keterlambatan (`ON_TIME`, `LOW` 0–6 jam, `MEDIUM` >6–24 jam, `HIGH` >24 jam) berdasarkan *configurable delay threshold*.
4. **`ExceptionService`**: Mengelola pelaporan insiden operasional dan perubahan status penyelesaian (`OPEN` → `INVESTIGATING` → `RESOLVED`) serta memicu notifikasi.
5. **`DashboardService`**: Menghitung metrik KPI dan agregasi grafik langsung dari basis data secara efisien tanpa *N+1 query problem*.
6. **`GeocodingService`**: Menghubungi API Nominatim OpenStreetMap untuk pencarian koordinat otomatis.
7. **`WeatherService`**: Mengambil kondisi cuaca aktual dari API Open-Meteo pada koordinat lokasi terbaru kargo (disertai catatan *non-causal telemetry disclaimer*).

### 3.2 Perancangan Basis Data (9 Tabel Utama & Kardinalitas)
Basis data CargoTrace terdiri atas 9 tabel yang saling berelasi:

| No | Nama Tabel | Fungsi Utama | Relasi & Kardinalitas Utama |
|---|---|---|---|
| 1 | `users` | Menyimpan akun pengguna & *role* (`admin`, `operator`, `customer`) | `1:N` ke `shipments`, `notifications`, `audit_logs` |
| 2 | `carriers` | Data master perusahaan operator logistik/pelayaran (kode unik) | `1:N` ke `shipments` |
| 3 | `locations` | Data master pelabuhan, bandara, gudang, dan koordinat GPS | `1:N` ke `shipments` (*origin* & *destination*) dan `tracking_events` |
| 4 | `shipments` | Data pengiriman utama, berat/volume, ETA, status FSM, dan *delay* | `N:1` ke `users`, `carriers`, `locations`; `1:N` ke *items*, *events*, *exceptions* |
| 5 | `shipment_items` | Daftar rincian muatan barang (*cargo manifest*) per pengiriman | `N:1` ke `shipments` |
| 6 | `tracking_events` | Riwayat kronologis perjalanan (*append-only milestone*) | `N:1` ke `shipments`, `locations`, `users` |
| 7 | `shipment_exceptions` | Catatan gangguan/insiden operasional & tingkat keparahan (*severity*) | `N:1` ke `shipments`, `users` |
| 8 | `notifications` | Pemberitahuan *in-app* untuk pengguna terkait perubahan status/insiden | `N:1` ke `users`, `shipments` |
| 9 | `audit_logs` | Jejak audit perubahan data penting (`old_values` & `new_values` JSON) | `N:1` ke `users` |

### 3.3 Pembagian Hak Akses Pengguna (Role-Based Access Control)
Seluruh *route* web dan *endpoint* API memeriksa otorisasi di sisi server melalui `RoleMiddleware` dan Laravel *Policies* (`ShipmentPolicy`, `CarrierPolicy`, `LocationPolicy`):
1. **Administrator (`admin@cargotrace.test`):** Mengakses seluruh *dashboard* analitik, mengatur parameter *delay threshold*, mengelola data master *Carriers* dan *Locations*, melihat seluruh pengiriman, serta memeriksa *System Audit Logs*.
2. **Logistics Operator (`operator@cargotrace.test`):** Membuat dan memperbarui pengiriman, mencatat *milestone* `tracking_events`, serta melaporkan dan menyelesaikan `shipment_exceptions`.
3. **Customer (`customer1@cargotrace.test` & `customer2@cargotrace.test`):** Hanya dapat melihat pengiriman miliknya sendiri (*strict data isolation*), memantau peta rute & cuaca, melihat *timeline*, serta menerima notifikasi.

### 3.4 Implementasi REST API (Laravel Sanctum)
Aplikasi menyediakan **18 *endpoint* REST API** berformat JSON yang dilindungi autentikasi token Laravel Sanctum dan *rate limiting*:
- **Autentikasi:** `POST /api/register`, `POST /api/login`, `POST /api/logout`, `GET /api/user`
- **Shipments & Tracking:** `GET /api/shipments`, `POST /api/shipments`, `GET /api/shipments/{id}`, `PUT/PATCH /api/shipments/{id}`, `DELETE /api/shipments/{id}`, `GET /api/shipments/{id}/tracking`, `POST /api/shipments/{id}/tracking`
- **Exceptions & Master Data:** `GET/POST /api/shipments/{id}/exceptions`, `PATCH /api/exceptions/{id}`, `GET/POST /api/carriers`, `GET/POST /api/locations`

---

## BAB IV: PENGUJIAN, KEAMANAN, DAN DEPLOYMENT

### 4.1 Keamanan Aplikasi (*Security Hardening*)
- **Password Hashing & Authentication:** Seluruh kata sandi di-*hash* menggunakan algoritma Bcrypt, dan setiap rute dilindungi oleh *middleware* autentikasi.
- **Server-Side Authorization:** Pembatasan akses tidak hanya menyembunyikan tombol di tampilan, tetapi divalidasi di *backend* (menghasilkan HTTP `403 Forbidden` jika *Customer* mencoba mengakses pengiriman milik *Customer* lain).
- **Validasi & Proteksi Injeksi:** Menggunakan *Form Request Validation* (HTTP `422 Unprocessable Entity`), proteksi token CSRF pada seluruh form, *Eloquent parameter binding* untuk mencegah SQL Injection, *Blade auto-escaping* terhadap XSS, dan `$fillable` untuk mencegah *Mass-Assignment Vulnerability*.
- **Proteksi Kredensial:** File `.env` dan `APP_KEY` tidak disimpan di repositori GitHub, melainkan dikelola melalui *Encrypted Environment Variables* di Vercel.

### 4.2 Pengujian Otomatis (*Automated Testing*)
Pengujian dilakukan menggunakan **PHPUnit 12** dengan basis data *in-memory* SQLite melalui perintah `php artisan test`. Seluruh rangkaian pengujian berhasil lulus **100% (136 *tests passed*, 617 *assertions*)**, mencakup:
- **`AuthTest` & `SecurityAuditTest`**: Menguji login valid/invalid, akses tanpa izin (*unauthorized*), isolasi data antar-*customer*, dan pencatatan *audit log*.
- **`ShipmentLifecycleTest` & `EtaCalculationTest`**: Menguji validasi transisi status FSM (menolak transisi ilegal dari status `DELIVERED`) serta akurasi perhitungan *delay* dan *severity*.
- **`ShipmentFilterTest` & `DashboardTest`**: Menguji pencarian *server-side*, multi-filter, *pagination*, dan akurasi perhitungan angka KPI pada *dashboard*.
- **`ExternalServicesTest` & `ApiTest`**: Menguji ketahanan integrasi API cuaca/geokoding saat *timeout* atau gagal (*HTTP fake/mocking*) serta kontrak respons JSON REST API (`200`, `201`, `401`, `403`, `404`, `422`).

### 4.3 Deployment Produksi (*Live Cloud Deployment*)
Aplikasi CargoTrace telah di-*deploy* secara *online* ke **Vercel Production** menggunakan runtime *serverless* **PHP 8.4 (`vercel-php@0.8.0`)** dan dapat diakses publik melalui:  
**https://cargo-trace-kappa.vercel.app**

Selain konfigurasi *serverless* Vercel (`vercel.json` dan `api/index.php`), repositori juga dilengkapi konfigurasi `Dockerfile` dan `docker-compose.yml` untuk kebutuhan *deployment* berbasis kontainer maupun VPS Ubuntu (Nginx + PHP-FPM + MySQL 8).

---

## BAB V: PENUTUP

### 5.1 Kesimpulan
Proyek **CargoTrace: Global Shipment Visibility & Tracking Platform** telah berhasil dibangun, diuji, didokumentasikan, dan di-*deploy* sesuai dengan seluruh spesifikasi rekayasa perangkat lunak pada mata kuliah Pemrograman Web 2. Dengan menerapkan pemisahan *Service Layer*, validasi *Finite State Machine* (FSM), aturan perhitungan keterlambatan deterministik, visualisasi peta Leaflet.js + API cuaca Open-Meteo, serta 136 pengujian otomatis PHPUnit, CargoTrace mampu memberikan visibilitas pengiriman logistik yang akurat, aman, dan terpusat bagi *Administrator*, *Logistics Operator*, maupun *Customer*.

### 5.2 Saran dan Pengembangan Selanjutnya
Untuk pengembangan di masa mendatang, sistem CargoTrace dapat diperluas dengan:
1. Integrasi *webhook* satelit AIS (*Automatic Identification System*) secara *real-time* untuk pembaruan posisi kapal otomatis di tengah samudra.
2. Dukungan telemetri sensor IoT kontainer berpendingin (*reefer temperature & humidity monitoring*).
3. Fitur ekspor dokumen pengiriman resmi *Bill of Lading* (BOL) ke dalam format PDF.

---

## DAFTAR PUSTAKA & ATRIBUSI
1. Dokumentasi Resmi Laravel 12 — [https://laravel.com/docs/12.x](https://laravel.com/docs/12.x)
2. Dokumentasi Leaflet.js Interactive Maps — [https://leafletjs.com](https://leafletjs.com)
3. Open-Meteo Weather Forecast API — [https://open-meteo.com](https://open-meteo.com)
4. OpenStreetMap Nominatim Geocoding API — [https://nominatim.org](https://nominatim.org)
5. Dokumentasi Chart.js — [https://www.chartjs.org](https://www.chartjs.org)
6. Dokumentasi Tailwind CSS v4 — [https://tailwindcss.com](https://tailwindcss.com)
