<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EtkinPromosyonService
{
    protected string $url;
    protected string $hash;
    protected string $email;
    protected string $userAgent;
    protected int $timeout;

    public function __construct()
    {
        $this->url = rtrim(config('etkin.api_url'), '/');
        $this->hash = config('etkin.hash');
        $this->email = config('etkin.email');
        $this->userAgent = config('etkin.user_agent');
        $this->timeout = config('etkin.timeout', 60);
    }

    /**
     * API'ye JSON POST isteği gönderir.
     * User-Agent: site adresi (www olmadan) zorunlu.
     */
    public function request(string $tip, array $params = []): array
    {
        $body = array_merge([
            'ebayi_eposta' => $this->email,
            'hash' => $this->hash,
            'tip' => $tip,
        ], $params);

        $response = Http::timeout($this->timeout)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'User-Agent' => $this->userAgent,
            ])
            ->post($this->url, $body);

        if (! $response->successful()) {
            Log::warning('Etkin API HTTP error', ['status' => $response->status(), 'tip' => $tip]);
            return [];
        }

        $data = $response->json();
        if (is_array($data) && isset($data['HATA'])) {
            Log::warning('Etkin API hata', ['HATA' => $data['HATA'], 'tip' => $tip]);
            return $data;
        }

        return $data;
    }

    /** index: sezon, kategoriler/ürünler indeksi ve MD5 */
    public function getIndex(): array
    {
        return $this->request('index');
    }

    /** Tüm kategoriler (üst+alt) */
    public function getTumKategoriler(string $siralamaTipi = 'kategori_id', string $siralama = 'DESC'): array
    {
        return $this->request('tum_kategoriler', [
            'siralama_tipi' => $siralamaTipi,
            'siralama' => $siralama,
        ]);
    }

    /** Kategoriler hiyerarşik (üst/alt) */
    public function getTumKategorilerHiyerasi(): array
    {
        return $this->request('tum_kategoriler_hiyerasi');
    }

    /** Tüm ürünler */
    public function getTumUrunler(string $siralamaTipi = 'urun_id', string $siralama = 'DESC'): array
    {
        return $this->request('tum_urunler', [
            'siralama_tipi' => $siralamaTipi,
            'siralama' => $siralama,
        ]);
    }

    /** Belirli kategorilerdeki ürünler */
    public function getArrayKategoriUrunler(array $kategoriIds, string $siralamaTipi = 'urun_id', string $siralama = 'DESC'): array
    {
        return $this->request('array_kategori_urunler', [
            'array_kategoriler' => $kategoriIds,
            'siralama_tipi' => $siralamaTipi,
            'siralama' => $siralama,
        ]);
    }

    /** Tekil ürün detay */
    public function getTekilUrun(int $urunId): array
    {
        return $this->request('tekil_urun', ['urun_id' => $urunId]);
    }

    /** Tekil stok + fiyat (anlık; rehberde anlık kullanım serbest) */
    public function getTekilStokFiyat(int $urunId): array
    {
        return $this->request('tekil_stok_fiyat', ['urun_id' => $urunId]);
    }
}
