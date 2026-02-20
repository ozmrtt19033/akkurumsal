<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Services\EtkinPromosyonService;
use Illuminate\Console\Command;

class SyncEtkinProductsCommand extends Command
{
    protected $signature = 'etkin:sync-products {--kategori= : Sadece bu kategori ID (etkin) ile çek}';

    protected $description = 'Etkin Promosyon API\'den ürünleri çekip veritabanına yazar.';

    public function handle(EtkinPromosyonService $api): int
    {
        $kategoriId = $this->option('kategori');
        if ($kategoriId) {
            $cat = Category::where('etkin_kategori_id', (int) $kategoriId)->first();
            if (! $cat) {
                $this->error('Kategori bulunamadı: ' . $kategoriId);
                return self::FAILURE;
            }
            $this->info('Kategori ürünleri çekiliyor: ' . $cat->isim);
            $data = $api->getArrayKategoriUrunler([(int) $kategoriId]);
        } else {
            $this->info('Tüm ürünler çekiliyor...');
            $data = $api->getTumUrunler();
        }

        if (isset($data['HATA'])) {
            $this->error('API Hata: ' . $data['HATA']);
            return self::FAILURE;
        }

        if (! is_array($data)) {
            $this->error('Beklenmeyen yanıt.');
            return self::FAILURE;
        }

        $count = 0;
        foreach ($data as $row) {
            if (! is_array($row) || empty($row['urun_id'])) {
                continue;
            }
            $etkinUrunId = (int) $row['urun_id'];
            $kategoriId = (int) ($row['kategori_id'] ?? 0);
            $category = Category::where('etkin_kategori_id', $kategoriId)->first();
            if (! $category) {
                continue;
            }
            $count++;
            Product::updateOrCreate(
                ['etkin_urun_id' => $etkinUrunId],
                [
                    'category_id' => $category->id,
                    'kategori_adi' => $row['kategori_adi'] ?? null,
                    'urun_kodu' => $row['urun_kodu'] ?? null,
                    'urun_kodgrup' => $row['urun_kodgrup'] ?? null,
                    'urun_isim' => $row['urun_isim'] ?? '',
                    'urun_baslik' => $row['urun_baslik'] ?? null,
                    'urun_aciklama' => $row['urun_aciklama'] ?? null,
                    'urun_renk' => $row['urun_renk'] ?? null,
                    'urun_ebat' => $row['urun_ebat'] ?? null,
                    'sira' => (int) ($row['sira'] ?? 0),
                    'ozellik' => $row['ozellik'] ?? null,
                    'imalat' => (int) ($row['imalat'] ?? 0) === 1,
                    'toplam_stok' => (int) ($row['toplam_stok'] ?? 0),
                    'urun_fiyat' => (float) ($row['urun_fiyat'] ?? 0),
                    'urun_fiyat_virgul' => $row['urun_fiyat_virgul'] ?? null,
                    'fiyat_kdv' => isset($row['fiyat_kdv']) ? (float) $row['fiyat_kdv'] : null,
                    'kirmiziurun' => (int) ($row['kirmiziurun'] ?? 0) === 1,
                    'urun_trase' => $row['urun_trase'] ?? null,
                    'urun_trase_dosya_isim' => $row['urun_trase_dosya_isim'] ?? null,
                    'urun_trase_dosya_boyut' => isset($row['urun_trase_dosya_boyut']) ? (int) $row['urun_trase_dosya_boyut'] : null,
                    'katalog_sayfa_no' => isset($row['katalog_sayfa_no']) ? (int) $row['katalog_sayfa_no'] : null,
                    'resim1' => $row['resim1'] ?? null,
                    'resim2' => $row['resim2'] ?? null,
                    'resim3' => $row['resim3'] ?? null,
                    'resim4' => $row['resim4'] ?? null,
                    'resim5' => $row['resim5'] ?? null,
                    'resim6' => $row['resim6'] ?? null,
                    'resim7' => $row['resim7'] ?? null,
                    'resim8' => $row['resim8'] ?? null,
                    'resim9' => $row['resim9'] ?? null,
                    'md5' => $row['md5'] ?? null,
                ]
            );
        }

        $this->info("{$count} ürün güncellendi.");
        return self::SUCCESS;
    }
}
