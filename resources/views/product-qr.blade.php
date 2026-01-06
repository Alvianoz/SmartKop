@extends('layout')

@section('title', 'QR Code - ' . $product->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 print:hidden">
        <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all">
            <i class="fa-solid fa-arrow-left mr-2"></i>
            Kembali ke Manage Products
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-200" id="qr-print-area">
        {{-- Product Info --}}
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
            <p class="text-gray-600">QR Code untuk scan produk</p>
        </div>

        {{-- Product Details --}}
        <div class="bg-gray-100 rounded-md p-6 mb-8">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Harga</p>
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Stok</p>
                    <p class="text-xl font-bold text-gray-900">{{ $product->stock }} pcs</p>
                </div>
                @if($product->category)
                <div class="col-span-2">
                    <p class="text-sm text-gray-600 mb-1">Kategori</p>
                    <p class="font-semibold text-gray-800">{{ $product->category }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- QR Code Display --}}
        <div class="text-center mb-8">
            <div class="inline-block p-6 bg-white rounded-md shadow border-4 border-gray-200">
                {!! $qrCode !!}
            </div>
            <p class="text-sm text-gray-600 mt-4">Scan QR code ini untuk menambahkan produk ke keranjang</p>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row gap-4 print:hidden">
            <button onclick="window.print()" 
                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gray-900 text-white rounded-md hover:shadow transition-all font-semibold">
                <i class="fa-solid fa-print mr-2"></i>
                Print QR Code
            </button>
        </div>

        {{-- Instructions --}}
        <div class="mt-8 p-6 bg-gray-100 rounded-md border border-gray-200 print:hidden">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center">
                <i class="fa-solid fa-info-circle mr-2"></i>
                Cara Menggunakan QR Code
            </h3>
            <ol class="list-decimal list-inside space-y-2 text-sm text-gray-700">
                <li>Buka halaman Shop di aplikasi</li>
                <li>Klik tombol "Scan QR Produk"</li>
                <li>Arahkan kamera ke QR code ini</li>
                <li>Produk akan otomatis ditambahkan ke keranjang</li>
            </ol>
        </div>
    </div>
</div>

{{-- Print Styles --}}
<style>
@media print {
    /* Hide everything except QR area */
    body * {
        visibility: hidden;
    }
    
    #qr-print-area, #qr-print-area * {
        visibility: visible;
    }
    
    #qr-print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
        border: none !important;
    }
    
    /* Hide navigation and footer */
    nav, footer, .print\:hidden {
        display: none !important;
    }
    
    /* Optimize page for printing */
    @page {
        margin: 1cm;
        size: A4;
    }
    
    /* Ensure colors print */
    .bg-gray-900,
    .bg-gray-700,
    .border-gray-200 {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        color-adjust: exact;
    }
    
    /* Center content */
    body {
        background: white;
    }
    
    /* Adjust QR size for print */
    #qr-print-area img {
        max-width: 400px !important;
        height: auto !important;
    }
}

/* Make sure QR is visible */
#qr-print-area img {
    display: block;
    margin: 0 auto;
}
</style>

<script>
// Keyboard shortcut for print
document.addEventListener('keydown', function(e) {
    // Ctrl+P or Cmd+P
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        window.print();
    }
});
</script>
@endsection