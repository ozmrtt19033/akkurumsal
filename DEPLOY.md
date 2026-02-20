# Akkurumsal – Sunucuya Deploy Rehberi

## Tek tık deploy (yerel Windows)

Güncellemeleri GitHub’a atıp sunucuda deploy etmek için PowerShell’de:

```powershell
cd C:\Users\murat\Desktop\akkurumsal
.\deploy-now.ps1
```

SSH şifresi sorulursa sunucu (cPanel) şifreni yaz. İlk kez sunucu kurulumu için aşağıdaki “İlk kurulum” adımlarını yap.

---

## 1. GitHub’a push (yerel)

Güncellemeleri GitHub’a göndermek:

```bash
git add -A
git commit -m "Ne değişti kısa açıklama"
git push origin main
```

---

## 2. Sunucuya SSH ile bağlanma

Barındırma panelindeki bilgilerle (kullanıcı: **akkurumsal**, IP: **185.126.217.130**):

```bash
ssh akkurumsal@185.126.217.130
```

Şifre veya SSH key ile giriş yap. İlk kez bağlanıyorsan evet de.

---

## 3. İlk kurulum (sadece bir kez)

### 3.1 Projeyi klonla ve script ile kur

SSH ile bağlan, sonra tek blok çalıştır:

```bash
cd ~ && git clone https://github.com/ozmrtt19033/akkurumsal.git && cd akkurumsal && bash setup-server.sh
```

Script composer, npm, key:generate yapacak. Bittikten sonra ekrandaki uyarıya göre:

### 3.2 .env düzenle

```bash
nano .env
```

Şunları mutlaka düzenle:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://akkurumsal.com`
- `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (panel MySQL bilgileri)
- `ETKIN_API_HASH`, `ETKIN_API_EMAIL`, `ETKIN_USER_AGENT=akkurumsal.com`

Kaydet ve çık (nano: Ctrl+O, Enter, Ctrl+X).

### 3.3 Migrate ve cache

```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan etkin:sync-categories
php artisan etkin:sync-products
```

### 3.4 Document root (Laravel `public`)

Sitenin açılması için document root’un **Laravel’in `public` klasörü** olması gerekir.

**cPanel:**

- **Domains** → akkurumsal.com → **Document Root** (veya “Root Directory”)
- Şu şekilde yap:
  - `public_html` yerine: `/home/akkurumsal/akkurumsal/public`
  - veya domain’i “Subdomain”/“Addon” ile `akkurumsal/public` gibi bir yola yönlendir.

**SSH ile symlink (isteğe bağlı):**

Eğer panel sadece `public_html` kullanıyorsa:

```bash
cd ~
mv public_html public_html.bak
ln -s akkurumsal/public public_html
```

---

## 4. Her güncellemede deploy (SSH ile)

Bilgisayarından tek komutla (şifre veya SSH key sorulur):

```bash
ssh akkurumsal@185.126.217.130 "cd ~/akkurumsal && git pull origin main && composer install --no-dev --optimize-autoloader && npm ci && npm run build && php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache"
```

Veya önce SSH’a gir, sonra sunucuda:

```bash
cd ~/akkurumsal
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

İstersen sunucudaki `deploy.sh` script’ini de kullanabilirsin (aşağıda).

---

## 5. Sadece dosya atma (Git kullanmadan)

Sunucuda Git yoksa veya sadece dosya kopyalamak istiyorsan:

**Windows (PowerShell) – SCP ile:**

```powershell
scp -r C:\Users\murat\Desktop\akkurumsal\* akkurumsal@185.126.217.130:~/akkurumsal/
```

`.env` ve `node_modules` gönderilmesin diye önce bunları hariç tut; en sağlıklısı yine de sunucuda `git clone` + `git pull` kullanmak.

**rsync (Git Bash / WSL):**

```bash
rsync -avz --exclude='.env' --exclude='node_modules' --exclude='.git' \
  /c/Users/murat/Desktop/akkurumsal/ \
  akkurumsal@185.126.217.130:~/akkurumsal/
```

Sonra SSH ile sunucuda:

```bash
cd ~/akkurumsal && composer install --no-dev && npm ci && npm run build && php artisan migrate --force && php artisan config:cache
```

---

## 6. Özet

| Ne zaman        | Nerede        | Komut / işlem |
|-----------------|---------------|----------------|
| Kod güncellemesi| Kendi PC      | `git add` → `git commit` → `git push` |
| Site güncellemesi | Sunucu (SSH) | `cd ~/akkurumsal` → `git pull` → composer, npm, artisan |
| İlk kurulum     | Sunucu (SSH)  | clone → .env → composer → npm → migrate → document root = `public` |

Sorun olursa: `php artisan config:clear` ve `storage/logs/laravel.log` dosyasına bak.
