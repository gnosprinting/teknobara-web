# Website Resmi Teknobara (`teknobara.co.id`)

Website profil perusahaan CV. Teknobara dengan 6 slide interaktif, tema default Light + toggle Dark, logo resmi `Teknobara-v4`, portofolio klien dinamis, dan showcase produk **LembarSuara**.

## Cara Menambah / Mengubah Project (Dinamis)

Daftar project di slide **02 Projects** dibaca otomatis dari file **`data/projects.json`** (tanpa perlu edit `index.php` atau database):

1. Unggah gambar tangkapan layar proyek (disarankan rasio **16:10** atau **16:9**, format `.jpg`/`.png`/`.webp`) ke folder `assets/projects/`.
2. Buka file **`data/projects.json`** (bisa langsung di GitHub → ikon pensil *Edit*, atau di cPanel File Manager).
3. Tambahkan 1 blok baru di dalam array `[ ... ]`:

```json
{
  "title": "Nama Instansi / Klien",
  "badge": "Kategori · Web / Mobile",
  "desc": "Deskripsi singkat proyek maksimal 2 kalimat.",
  "img": "assets/projects/nama-file.jpg",
  "service": "Application",
  "cta": "Konsultasi Proyek Serupa",
  "url": "https://contoh-link-proyek.id"
}
```

- Field `"url"` bersifat opsional (kosongkan `""` jika tidak ingin menampilkan tombol **Lihat Website**).
- Pilihan `"service"` yang otomatis tercentang di form Hire Us: `Application`, `Web Design`, `Server & Hosting`, `Networking`, `Graphic Design`, `Outsourcing`, `Demo LembarSuara`.

## Deploy Otomatis ke cPanel (`Git™ Version Control`)

File `.cpanel.yml` otomatis menyalin `index.php`, `assets/`, dan `data/` ke `/home/teknoba1/public_html/tekno/`.

Setiap ada perubahan di GitHub, cukup buka **cPanel → Git™ Version Control → Manage → Pull or Deploy → Update from Remote → Deploy HEAD Commit**.
