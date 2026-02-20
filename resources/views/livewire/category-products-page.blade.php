<div>
    <div class="flex flex-col lg:flex-row gap-8">
        <aside class="lg:w-56 shrink-0">
            <div class="bg-white border border-slate-200 rounded-xl p-4 sticky top-24">
                <h3 class="font-semibold text-slate-800 mb-3">Kategoriler</h3>
                <ul class="space-y-1 text-sm">
                    @foreach($sidebarCategories as $cat)
                        <li>
                            <a href="{{ route('categories.show', $cat) }}"
                               class="block py-1.5 {{ $cat->id === $category->id ? 'text-slate-900 font-medium' : 'text-slate-600 hover:text-slate-900' }}">
                                {{ $cat->isim }}
                            </a>
                            @if($cat->children->isNotEmpty())
                                <ul class="pl-3 mt-1 space-y-0.5">
                                    @foreach($cat->children as $child)
                                        <li>
                                            <a href="{{ route('categories.show', $child) }}"
                                               class="block py-0.5 {{ $child->id === $category->id ? 'text-slate-900 font-medium' : 'text-slate-500 hover:text-slate-700' }}">
                                                {{ $child->isim }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        <div class="flex-1">
            <h1 class="text-xl font-semibold text-slate-800 mb-6">{{ $category->isim }}</h1>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @forelse($products as $product)
                    <a href="{{ route('products.show', $product) }}"
                       class="group block bg-white border border-slate-200 rounded-xl overflow-hidden hover:shadow-lg hover:border-slate-300 transition">
                        <div class="aspect-square bg-slate-100 flex items-center justify-center overflow-hidden">
                            @if($product->ana_resim)
                                <img src="{{ $product->ana_resim }}" alt="{{ $product->urun_isim }}"
                                     class="w-full h-full object-contain group-hover:scale-105 transition duration-300" loading="lazy">
                            @else
                                <span class="text-slate-400 text-sm">Görsel yok</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-slate-800 font-medium text-sm line-clamp-2">{{ $product->urun_isim }}</p>
                            <p class="text-slate-600 font-semibold mt-1">{{ number_format($product->urun_fiyat, 2, ',', '.') }} ₺ + KDV</p>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-slate-500 py-12 text-center bg-slate-50 rounded-xl border border-slate-200">Bu kategoride ürün bulunamadı.</p>
                @endforelse
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
