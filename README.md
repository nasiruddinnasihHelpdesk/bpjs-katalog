# Katalog Web Service BPJS Kesehatan — Trust Mark (PHP)

Aplikasi katalog API interaktif berbasis **PHP 8+** (tanpa dependensi eksternal / zero-Composer) untuk dokumentasi dan pengujian bridging seluruh layanan **BPJS Kesehatan Trust Mark** (Development).

## Cakupan Katalog

- **8 Kelompok Layanan** · **50 Halaman Katalog** · **203 Endpoint API** · **11 Skema Resource HL7 FHIR**
  1. **Base URL** (Development & Catatan Umum)
  2. **Aplicares** (Ketersediaan Kamar)
  3. **VClaim (FKRTL)** (Panduan, Signature, Decrypt, Peserta, Monitoring, LPK, PRB, Referensi, Rencana Kontrol/SPRI + `formPRB`, Rujukan, SEP v1.1 & v2.0)
  4. **Antrean RS** (WS BPJS & WS RS Mobile JKN)
  5. **Apotek** (Referensi, Obat, Pelayanan Obat, Resep, SEP, Monitoring, Rekap PRB)
  6. **PCare (FKTP)** (Signature, Decrypt, Pendaftaran, Kunjungan + `Ref_TACC`, Peserta, Obat, Tindakan, MCU, Diagnosa, Dokter, Kelompok Prolanis, Kesadaran, Poli, Provider, Spesialis, Status Pulang, Alergi, Prognosa, Skrining)
  7. **Antrean FKTP** (WS FKTP v1/v2 & WS BPJS)
  8. **i-Care JKN / WS Rekam Medis** (i-Care FKRTL/FKTP, Insert Rekam Medis, Medical Record Format HL7 FHIR, Signature FKRTL/FKTP, Decrypt, Help GZip + AES)

## Fitur Utama

- **Pencarian Instan (`Ctrl+K`)** dengan filter HTTP Method (`GET`, `POST`, `PUT`, `DELETE`, `FHIR`) dan navigasi keyboard.
- **Toggle Resolve Base URL** (beralih instan antara placeholder `{Base URL}` dan URL Development lengkap).
- **Auto Code Snippet Generator** (`cURL`, `PHP`, `JavaScript fetch`, `Python requests`) di setiap endpoint.
- **Try-It Sandbox Drawer** (Mode Simulasi lengkap dengan demo enkripsi AES-256-CBC + LZ-String, dan Mode Live Proxy PHP cURL).
- **PHP Developer Workbench** (`?tool=signature`):
  - Generator `X-signature` (HMAC-SHA256) & `X-authorization` (Base64 PCare/i-Care FKTP)
  - Decryptor & Demo Encryptor **AES-256-CBC + Pure-PHP LZ-String**
  - Enkripsi & Dekripsi `dataMR` (**GZip + AES-256-CBC**) untuk e-Rekam Medis
  - API Playground
- **Export Postman Collection v2.1** (seluruh katalog atau per kelompok layanan).
- **Tema Light & Dark**, **Bookmark Endpoint (`★`)**, dan **Profil Kredensial Lokal** (`localStorage`).

## Cara Menjalankan

Jalankan langsung menggunakan PHP built-in server:

```bash
php -S localhost:8080
```

Lalu buka `http://localhost:8080` di browser Anda, atau arahkan DocumentRoot Apache / Nginx / Laragon / XAMPP ke folder proyek ini.
