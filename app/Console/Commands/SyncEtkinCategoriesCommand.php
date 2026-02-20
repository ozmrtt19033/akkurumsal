<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Services\EtkinPromosyonService;
use Illuminate\Console\Command;

class SyncEtkinCategoriesCommand extends Command
{
    protected $signature = 'etkin:sync-categories';

    protected $description = 'Etkin Promosyon API\'den kategorileri çekip veritabanına yazar.';

    public function handle(EtkinPromosyonService $api): int
    {
        $this->info('Kategoriler çekiliyor...');
        $data = $api->getTumKategoriler();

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
            if (! is_array($row) || empty($row['kategori_id'])) {
                continue;
            }
            $count++;
            Category::updateOrCreate(
                ['etkin_kategori_id' => (int) $row['kategori_id']],
                [
                    'ustkategori_id' => (int) ($row['ustkategori_id'] ?? 0),
                    'anasayfa_gosterim' => (int) ($row['anasayfa_gosterim'] ?? 0) === 1,
                    'anasayfa_sira' => (int) ($row['anasayfa_sira'] ?? 0),
                    'isim' => $row['isim'] ?? '',
                    'sira' => (int) ($row['sira'] ?? 0),
                    'aciklama' => $row['aciklama'] ?? null,
                    'resim' => $row['resim'] ?? null,
                    'kat_icon' => $row['kat_icon'] ?? null,
                    'md5' => $row['md5'] ?? null,
                ]
            );
        }

        $this->info("{$count} kategori güncellendi.");
        return self::SUCCESS;
    }
}
