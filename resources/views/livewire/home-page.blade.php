<div>
    {{-- Hero (Tarkan tarzı slogan) --}}
    <section class="mb-12 rounded-2xl bg-slate-800 text-white overflow-hidden">
        <div class="px-6 py-12 md:py-16 text-center">
            <h1 class="text-2xl md:text-4xl font-bold tracking-tight mb-3">Güçlü Çözüm Ortağınız</h1>
            <p class="text-slate-300 text-lg max-w-2xl mx-auto">Kurumsal promosyon ve ihtiyaçlarınız için geniş ürün yelpazesi. Marka değerinizi yükseltecek ürünler burada.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('categories.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-white text-slate-800 font-medium hover:bg-slate-100 transition">Kategoriler</a>
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-lg border border-slate-500 text-white font-medium hover:bg-slate-700 transition">Tüm Ürünler</a>
            </div>
        </div>
    </section>

    {{-- Kategoriler --}}
    <section id="kategoriler" class="mb-12">
        <h2 class="text-xl font-semibold text-slate-800 mb-6">Kategoriler</h2>
        @if($categories->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($categories as $cat)
                    <a href="{{ route('categories.show', $cat) }}"
                       class="group flex flex-col items-center justify-center p-5 bg-white border border-slate-200 rounded-xl hover:border-slate-400 hover:shadow-md transition text-center min-h-[120px]">
                        <span class="text-slate-700 font-medium group-hover:text-slate-900">{{ $cat->isim }}</span>
                    </a>
                @endforeach
            </div>
            <div class="mt-6">
                <a href="{{ route('categories.index') }}" class="text-slate-600 hover:text-slate-900 font-medium inline-flex items-center gap-1">Tüm kategoriler <span aria-hidden="true">→</span></a>
            </div>
        @else
            <div class="bg-slate-100 border border-slate-200 rounded-xl p-6 text-center text-slate-600">
                <p>Henüz kategori yok. E-Bayi API bilgilerinizi .env dosyasına ekleyip <code class="bg-slate-200 px-2 py-1 rounded text-sm">php artisan etkin:sync-categories</code> çalıştırın.</p>
            </div>
        @endif
    </section>

    {{-- Öne çıkan ürünler (Çok Satanlar tarzı) --}}
    <section>
        <h2 class="text-xl font-semibold text-slate-800 mb-6">Öne Çıkan Ürünler</h2>
        @if($featuredProducts->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($featuredProducts as $product)
                    <a href="{{ route('products.show', $product) }}"
                       class="group block bg-white border border-slate-200 rounded-xl overflow-hidden hover:shadow-lg hover:border-slate-300 transition">
                        <div class="aspect-square bg-slate-100 flex items-center justify-center overflow-hidden">
                            @if($product->ana_resim)
                                <img src="{{ $product->ana_resim }}" alt="{{ $product->urun_isim }}"
                                     class="w-full h-full object-contain group-hover:scale-105 transition duration-300"
                                     loading="lazy">
                            @else
                                <span class="text-slate-400 text-sm">Görsel yok</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-slate-800 font-medium text-sm line-clamp-2">{{ $product->urun_isim }}</p>
                            <p class="text-slate-600 font-semibold mt-1">{{ number_format($product->urun_fiyat, 2, ',', '.') }} ₺ + KDV</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="text-slate-600 hover:text-slate-900 font-medium inline-flex items-center gap-1">Tüm ürünler <span aria-hidden="true">→</span></a>
            </div>
        @else
            <div class="bg-slate-100 border border-slate-200 rounded-xl p-6 text-center text-slate-600">
                <p>Henüz ürün yok. <code class="bg-slate-200 px-2 py-1 rounded text-sm">php artisan etkin:sync-products</code> ile ürünleri çekebilirsiniz.</p>
            </div>
        @endif
    </section>
</div>
