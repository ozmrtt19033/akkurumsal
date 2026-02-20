<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Anasayfa' }} – {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
    {{-- Üst bar (iletişim / kurumsal) --}}
    <div class="bg-slate-800 text-slate-200 text-sm">
        <div class="container mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-2">
            <span>Kurumsal promosyon ve ihtiyaçlarınız için güvenilir çözüm ortağınız.</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}#kategoriler" class="hover:text-white transition">Kategoriler</a>
                <a href="{{ route('products.index') }}" class="hover:text-white transition">Tüm Ürünler</a>
            </div>
        </div>
    </div>

    {{-- Ana header --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="text-2xl font-bold text-slate-800 tracking-tight">Akkurumsal</span>
                </a>
                <form action="{{ route('products.index') }}" method="get" class="flex-1 max-w-xl lg:mx-8">
                    <div class="relative">
                        <input type="search" name="q" value="{{ request('q') }}"
                               placeholder="Ürün veya kategori ara..."
                               class="w-full rounded-lg border border-slate-300 bg-slate-50 py-2.5 pl-4 pr-10 text-slate-800 placeholder-slate-500 focus:border-slate-500 focus:ring-2 focus:ring-slate-200 outline-none transition">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-slate-500 hover:text-slate-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </div>
                </form>
                <nav class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-slate-600 hover:text-slate-900 font-medium transition">Anasayfa</a>
                    <a href="{{ route('categories.index') }}" class="text-slate-600 hover:text-slate-900 font-medium transition">Kategoriler</a>
                    <a href="{{ route('products.index') }}" class="text-slate-600 hover:text-slate-900 font-medium transition">Ürünler</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="min-h-[60vh]">
        <div class="container mx-auto px-4 py-8">
            {{ $slot ?? '' }}
        </div>
    </main>

    {{-- Footer (Tarkan tarzı kolonlar) --}}
    <footer class="bg-slate-800 text-slate-300 mt-12">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-white font-semibold text-lg mb-4">Akkurumsal</h3>
                    <p class="text-sm">Kurumsal promosyon ürünleri ve ihtiyaçlarınız için geniş ürün yelpazesi.</p>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Kategoriler</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Tüm Kategoriler</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Tüm Ürünler</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Hızlı Erişim</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Anasayfa</a></li>
                        <li><a href="{{ route('home') }}#kategoriler" class="hover:text-white transition">Kategoriler</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Ürünler</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">İletişim</h3>
                    <p class="text-sm">E-Bayi entegrasyonu ile güncel ürün ve fiyat bilgisi.</p>
                </div>
            </div>
            <div class="border-t border-slate-700 mt-8 pt-8 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} Akkurumsal. Tüm hakları saklıdır.
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
