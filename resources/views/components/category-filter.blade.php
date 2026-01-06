{{-- Category Filter Component --}}
{{-- Usage: @include('components.category-filter', ['categories' => $categories, 'products' => $products, 'totalProducts' => $totalProducts]) --}}

<div class="bg-white p-4 rounded-md shadow border border-gray-200 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        {{-- Filter Title & Mobile Product Count --}}
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-md bg-gray-800 flex items-center justify-center">
                    <i class="fa-solid fa-filter text-white"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Filter Kategori</h3>
                    <p class="text-xs text-gray-500 sm:hidden">
                        @if(isset($products) && method_exists($products, 'total'))
                            {{ $products->total() }} produk
                        @else
                            {{ $products->count() ?? 0 }} produk
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Category Filter Buttons --}}
        <div class="flex flex-wrap gap-2">
            {{-- All Categories Button --}}
            <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-semibold transition-all {{ !request('category') ? 'bg-gray-900 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                <i class="fa-solid fa-th-large"></i>
                <span>Semua</span>
                <span class="bg-white/20 px-2 py-0.5 rounded-full text-xs">{{ $totalProducts ?? 0 }}</span>
            </a>

            {{-- Dynamic Category Buttons --}}
            @if(isset($categories) && count($categories) > 0)
                @foreach($categories as $category)
                    <a href="{{ request()->fullUrlWithQuery(['category' => $category['slug'], 'page' => null]) }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-semibold transition-all {{ request('category') === $category['slug'] ? 'bg-gray-900 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                       title="{{ $category['name'] }} ({{ $category['count'] }} produk)">
                        <i class="{{ $category['icon'] ?? 'fa-solid fa-tag' }}"></i>
                        <span>{{ $category['name'] }}</span>
                        <span class="{{ request('category') === $category['slug'] ? 'bg-white/20' : 'bg-gray-200' }} px-2 py-0.5 rounded-full text-xs">{{ $category['count'] }}</span>
                    </a>
                @endforeach
            @else
                <span class="text-xs text-gray-400 italic px-3 py-2">
                    Belum ada kategori tersedia
                </span>
            @endif

            {{-- Clear Filters Button --}}
            @if(request('category') || request('search'))
                <a href="{{ url()->current() }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-semibold bg-gray-100 text-gray-700 border border-gray-200 hover:bg-gray-200 transition-all"
                   title="Hapus semua filter">
                    <i class="fa-solid fa-times"></i>
                    <span class="hidden sm:inline">Hapus Filter</span>
                </a>
            @endif
        </div>

        {{-- Product Count (Desktop) --}}
        <div class="hidden sm:block text-sm text-gray-500 font-medium">
            @if(isset($products) && method_exists($products, 'total'))
                {{ $products->total() }} dari {{ $totalProducts ?? 0 }}
            @else
                {{ $products->count() ?? 0 }} dari {{ $totalProducts ?? 0 }}
            @endif
        </div>
    </div>

    {{-- Active Filters Display --}}
    @if(request('category') || request('search') || request('sort'))
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-gray-600 flex items-center gap-1">
                    <i class="fa-solid fa-tag text-indigo-500"></i>
                    Filter aktif:
                </span>
                
                @if(request('search'))
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 text-gray-700 rounded-md text-xs font-semibold border border-gray-200">
                        <i class="fa-solid fa-search"></i>
                        <span>"{{ request('search') }}"</span>
                        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" 
                           class="hover:text-red-600 transition-colors">
                            <i class="fa-solid fa-times"></i>
                        </a>
                    </span>
                @endif

                @if(request('category'))
                    @php
                        $activeCategory = collect($categories ?? [])->firstWhere('slug', request('category'));
                    @endphp
                    @if($activeCategory)
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 text-gray-700 rounded-md text-xs font-semibold border border-gray-200">
                            <i class="{{ $activeCategory['icon'] ?? 'fa-solid fa-tag' }}"></i>
                            <span>{{ $activeCategory['name'] }}</span>
                            <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" 
                               class="hover:text-red-600 transition-colors">
                                <i class="fa-solid fa-times"></i>
                            </a>
                        </span>
                    @endif
                @endif

                @if(request('sort') && request('sort') !== 'newest')
                    @php
                        $sortLabels = [
                            'oldest' => 'Terlama',
                            'price_low' => 'Harga Terendah', 
                            'price_high' => 'Harga Tertinggi',
                            'name_asc' => 'Nama A-Z',
                            'name_desc' => 'Nama Z-A',
                            'stock' => 'Stok Tersedia'
                        ];
                        $sortLabel = $sortLabels[request('sort')] ?? request('sort');
                    @endphp
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 text-gray-700 rounded-md text-xs font-semibold border border-gray-200">
                        <i class="fa-solid fa-sort"></i>
                        <span>{{ $sortLabel }}</span>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => null]) }}" 
                           class="hover:text-red-600 transition-colors">
                            <i class="fa-solid fa-times"></i>
                        </a>
                    </span>
                @endif

                {{-- Quick Clear All Button --}}
                @if((request('category') || request('search') || request('sort')))
                    <a href="{{ url()->current() }}" 
                       class="inline-flex items-center gap-1 text-xs text-gray-700 hover:text-gray-900 font-semibold ml-2 px-3 py-1.5 border-2 border-gray-200 rounded-md hover:bg-gray-100 transition-all">
                        <i class="fa-solid fa-refresh"></i>
                        <span>Reset Semua</span>
                    </a>
                @endif
            </div>
        </div>
    @endif

    {{-- No Results Message --}}
    @if(isset($products) && $products->count() === 0 && (request('category') || request('search')))
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center justify-between bg-gray-100 border-l-4 border-gray-300 rounded-md p-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-exclamation-triangle text-gray-600 text-xl"></i>
                    <span class="text-sm font-medium text-gray-700">Tidak ada produk yang sesuai dengan filter Anda</span>
                </div>
                <a href="{{ url()->current() }}" 
                   class="px-4 py-2 bg-gray-900 text-white font-semibold rounded-md hover:shadow transition-all text-sm">
                    Lihat Semua
                </a>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categoryButtons = document.querySelectorAll('a[href*="category"]');
        const clearButton = document.querySelector('a[href="{{ url()->current() }}"]');

        categoryButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.classList.contains('bg-gray-900')) {
                    return;
                }

                const originalContent = this.innerHTML;
                this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span class="hidden sm:inline ml-2">Loading...</span>';
                this.style.pointerEvents = 'none';
                
                setTimeout(() => {
                    if (this.style.pointerEvents === 'none') {
                        this.innerHTML = originalContent;
                        this.style.pointerEvents = 'auto';
                    }
                }, 10000);
            });
        });

        if (clearButton) {
            clearButton.addEventListener('click', function(e) {
                this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span class="ml-2">Clearing...</span>';
                this.style.pointerEvents = 'none';
            });
        }
    });
</script>