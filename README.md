# Media Pembelajaran Offline (HTML/CSS/JS → APK)

Aplikasi pembelajaran offline dengan halaman utama berisi 3 tombol (**Profil**, **Capaian**, dan **Tujuan**), tanpa database / tanpa Google Sheets.

## Struktur Proyek
- `www/` — Kode aplikasi web (`index.html`, `style.css`, `data.js`, `app.js`)
- `android/` — Project Android hasil generate Capacitor (siap di-build menjadi `.apk`)
- `.github/workflows/build-apk.yml` — Workflow GitHub Actions untuk build `.apk` otomatis di cloud

## 1. Edit Konten Materi
Buka `www/data.js` lalu ubah isi `profil`, `capaian`, dan `tujuan` sesuai kebutuhan.
Untuk preview cepat di browser, buka `www/index.html` atau akses lewat Laragon (`http://localhost/media/www/`).

Setiap kali selesai mengedit file di folder `www/`, jalankan:
```bash
npx cap sync android
```

## 2. Cara Ekspor ke APK

### Opsi A: Build Lokal (Jika Android Studio / JDK 21+ sudah terpasang)
```bash
npx cap open android
```
Di Android Studio: klik **Build → Build Bundle(s) / APK(s) → Build APK(s)**.
Atau lewat terminal:
```bash
cd android
.\gradlew assembleDebug
```
File APK akan muncul di `android/app/build/outputs/apk/debug/app-debug.apk`.

### Opsi B: Build di Cloud via GitHub Actions (Tanpa Install Android Studio)
1. Upload/push folder proyek ini ke repository GitHub Anda.
2. Buka tab **Actions** di GitHub, lalu pilih workflow **Build Android APK** (atau jalankan manual via **Run workflow**).
3. Setelah selesai, download file `media-pembelajaran-debug` (berisi `app-debug.apk`) dari bagian **Artifacts**.
