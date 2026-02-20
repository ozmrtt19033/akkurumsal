<div>
    <h1 class="text-2xl font-semibold text-slate-800 mb-2">Kategoriler</h1>
    <p class="text-slate-600 mb-8">Ürünlerimize kategorilere göz atın.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($categories as $cat)
            <a href="{{ route('categories.show', $cat) }}"
               class="block bg-white border border-slate-200 rounded-xl p-5 hover:border-slate-400 hover:shadow-md transition">
                <span class="font-medium text-slate-800 hover:text-slate-900">{{ $cat->isim }}</span>
                @if($cat->children->isNotEmpty())
                    <ul class="mt-3 pl-4 space-y-1 text-sm text-slate-600 border-l-2 border-slate-200">
                        @foreach($cat->children as $child)
                            <li>
                                <a href="{{ route('categories.show', $child) }}" class="hover:text-slate-900">
                                    {{ $child->isim }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </a>
        @empty
            <div class="col-span-full bg-slate-100 border border-slate-200 rounded-xl p-8 text-center text-slate-600">
                Kategori bulunamadı. E-Bayi API ayarlarını yapıp <code class="bg-slate-200 px-2 py-1 rounded text-sm">php artisan etkin:sync-categories</code> çalıştırın.
            </div>
        @endforelse
    </div>
</div>
