<div>
    <nav class="text-sm text-slate-500 mb-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-slate-700">Anasayfa</a>
        <span class="mx-1">/</span>
        <a href="{{ route('categories.show', $product->category) }}" class="hover:text-slate-700">{{ $product->category->isim }}</a>
        <span class="mx-1">/</span>
        <span class="text-slate-800">{{ $product->urun_isim }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        <div class="lg:w-1/2">
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden aspect-square flex items-center justify-center bg-slate-50">
                @if($product->ana_resim)
                    <img src="{{ $product->ana_resim }}" alt="{{ $product->urun_isim }}" class="max-w-full max-h-full object-contain">
                @else
                    <span class="text-slate-400">Görsel yok</span>
                @endif
            </div>
            @if($product->resim2 || $product->resim3)
                <div class="flex gap-2 mt-3">
                    @foreach([$product->resim2, $product->resim3] as $img)
                        @if($img)
                            <div class="w-20 h-20 rounded-lg border border-slate-200 overflow-hidden bg-slate-100 flex items-center justify-center">
                                <img src="{{ $img }}" alt="" class="max-w-full max-h-full object-contain">
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:w-1/2">
            <h1 class="text-2xl font-semibold text-slate-800">{{ $product->urun_isim }}</h1>
            @if($product->urun_kodu)
                <p class="text-slate-500 text-sm mt-1">Ürün kodu: {{ $product->urun_kodu }}</p>
            @endif

            <div class="mt-6 p-5 bg-slate-50 border border-slate-200 rounded-xl">
                <p class="text-2xl font-bold text-slate-800">
                    {{ number_format($liveFiyat ?? $product->urun_fiyat, 2, ',', '.') }} ₺
                    <span class="text-base font-normal text-slate-600">+ %{{ $product->fiyat_kdv ?? 18 }} KDV</span>
                </p>
                <p class="text-slate-600 mt-2">
                    Stok: <strong>{{ $liveToplamStok !== null ? $liveToplamStok : $product->toplam_stok }}</strong> adet
                </p>
                <button type="button"
                        wire:click="refreshStokFiyat"
                        wire:loading.attr="disabled"
                        class="mt-3 text-sm text-slate-600 hover:text-slate-900 disabled:opacity-50">
                    <span wire:loading.remove>Anlık stok/fiyat güncelle</span>
                    <span wire:loading>Güncelleniyor...</span>
                </button>
            </div>

            @if($product->urun_aciklama)
                <div class="mt-6">
                    <h2 class="text-lg font-semibold text-slate-800">Açıklama</h2>
                    <div class="text-slate-600 mt-2 prose prose-slate max-w-none">{!! nl2br(e($product->urun_aciklama)) !!}</div>
                </div>
            @endif

            @if($product->urun_renk || $product->urun_ebat)
                <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-600">
                    @if($product->urun_renk)<span>Renk: {{ $product->urun_renk }}</span>@endif
                    @if($product->urun_ebat)<span>Ebat: {{ $product->urun_ebat }}</span>@endif
                </div>
            @endif
        </div>
    </div>
</div>
