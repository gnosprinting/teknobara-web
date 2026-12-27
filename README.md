# Website Resmi Teknobara (`teknobara.co.id`)

Website profil perusahaan CV. Teknobara dengan 6 slide interaktif, tema default Light + toggle Dark, logo resmi `Teknobara-v4`, portofolio klien, dan showcase produk **LembarSuara**.

## Deploy Otomatis ke cPanel (`Git™ Version Control`)

File `.cpanel.yml` sudah disiapkan untuk menyalin `index.php` dan `assets/` secara aman ke `/home/teknoba1/public_html/tekno/` tanpa menyentuh folder proyek lain di `public_html`.

### Langkah Pertama di cPanel:
1. Buka **cPanel → Files → Git™ Version Control → Create**.
2. Aktifkan **Clone a Repository**.
3. Masukkan **Clone URL** repo GitHub ini.
4. **Repository Path:** `/home/teknoba1/repositories/teknobara-web` *(di luar `public_html` agar `.git` aman)*.
5. **Repository Name:** `teknobara-web` → klik **Create**.
6. Klik **Manage → Pull or Deploy → Deploy HEAD Commit**.

### Untuk Update Berikutnya:
Cukup `git push` ke GitHub, lalu di cPanel klik **Update from Remote** → **Deploy HEAD Commit**.
