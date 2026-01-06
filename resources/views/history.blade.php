@extends('layout')

@section('title', 'History Transaksi')

@section('content')
    <div class="bg-white p-6 rounded-md shadow border border-gray-200">

        {{-- Alert Messages --}}
        @if (session('success'))
            <div class="mb-6 p-4 bg-gray-100 border-l-4 border-gray-300 rounded-md">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-gray-800 flex items-center justify-center">
                        <i class="fa-solid fa-check text-white"></i>
                    </div>
                    <p class="text-gray-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-gray-100 border-l-4 border-gray-300 rounded-md">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-gray-800 flex items-center justify-center">
                        <i class="fa-solid fa-exclamation-triangle text-white"></i>
                    </div>
                    <p class="text-gray-700 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Riwayat Transaksi</h1>
                <p class="text-sm text-gray-500">Kelola dan export data transaksi</p>
            </div>
            <button id="exportButton"
                class="mt-4 md:mt-0 flex items-center space-x-2 bg-gray-900 text-white px-6 py-3 rounded-md hover:shadow transition-all font-semibold">
                <i class="fa-solid fa-file-excel"></i>
                <span>Export ke Excel</span>
            </button>
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table id="historyTable" class="w-full text-sm text-left">
                <thead class="text-xs uppercase bg-gradient-to-r from-indigo-50 to-purple-50 text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold">ID Transaksi</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Nama Kasir</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Tanggal</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Total Item</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Total Harga</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Metode</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trx)
                        <tr class="bg-white border-b hover:bg-gray-50 transition-all">
                            <th scope="row" class="px-6 py-4 font-semibold text-gray-900">
                                {{ $trx->invoice_number }}
                            </th>
                            <td class="px-6 py-4 text-gray-700">{{ $trx->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $trx->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $trx->products->sum('pivot.quantity') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                    {{ ucfirst($trx->payment_method) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button class="detail-btn px-4 py-2 bg-gray-800 text-white rounded-md hover:shadow transition-all text-xs font-semibold"
                                        data-transaction-id="{{ $trx->id }}">
                                        <i class="fa-solid fa-eye mr-1"></i>Detail
                                    </button>

                                    @if (in_array(Auth::user()->role, ['kasir', 'pengelola']))
                                        <form action="{{ route('history.destroy', $trx->id) }}" method="POST" class="inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn px-4 py-2 bg-gray-700 text-white rounded-md hover:shadow transition-all text-xs font-semibold"
                                                data-invoice="{{ $trx->invoice_number }}">
                                                <i class="fa-solid fa-trash mr-1"></i>Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-20 text-gray-500">
                                <i class="fa-solid fa-inbox text-6xl text-gray-300 mb-4 block"></i>
                                <p class="text-lg font-medium">
                                    @if (request('search'))
                                        Transaksi dengan kata kunci "{{ request('search') }}" tidak ditemukan.
                                    @else
                                        Belum ada riwayat transaksi.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Detail Transaksi --}}
    <div id="detailModal" class="fixed inset-0 bg-black/60 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-10 mx-auto p-6 border max-w-4xl shadow rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">Detail Transaksi</h3>
                        <p class="text-sm text-gray-500 mt-1">Informasi lengkap transaksi</p>
                    </div>
                    <button id="closeDetailModal" class="text-gray-400 hover:text-gray-600 p-2 rounded-lg hover:bg-gray-100">
                        <i class="fa-solid fa-times text-2xl"></i>
                    </button>
                </div>

                <div id="detailLoading" class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-gray-800"></div>
                    <p class="mt-4 text-gray-500 font-medium">Memuat data...</p>
                </div>

                <div id="detailContent" class="hidden">
                    <div class="bg-gray-100 p-6 rounded-md mb-6 border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="mb-4">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">ID Transaksi</span>
                                    <p id="detail-invoice" class="text-lg font-bold text-gray-900 mt-1"></p>
                                </div>
                                <div class="mb-4">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Nama Kasir</span>
                                    <p id="detail-cashier" class="text-base text-gray-800 mt-1"></p>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Tanggal Transaksi</span>
                                    <p id="detail-date" class="text-base text-gray-800 mt-1"></p>
                                </div>
                            </div>
                            <div>
                                <div class="mb-4">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Metode Pembayaran</span>
                                    <p id="detail-payment" class="text-base text-gray-800 mt-1"></p>
                                </div>
                                <div class="mb-4">
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Total Item</span>
                                    <p id="detail-total-items" class="text-base text-gray-800 mt-1"></p>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-gray-500 uppercase">Total Pembayaran</span>
                                    <p id="detail-total-amount" class="text-2xl font-bold text-gray-900 mt-1"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-bold text-gray-800 mb-4">Daftar Produk</h4>
                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs uppercase bg-gray-100 text-gray-700">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 font-semibold">Nama Produk</th>
                                        <th scope="col" class="px-4 py-3 font-semibold">Kategori</th>
                                        <th scope="col" class="px-4 py-3 text-center font-semibold">Qty</th>
                                        <th scope="col" class="px-4 py-3 text-right font-semibold">Harga Satuan</th>
                                        <th scope="col" class="px-4 py-3 text-right font-semibold">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="detail-products-list"></tbody>
                                <tfoot class="bg-gradient-to-r from-indigo-50 to-purple-50">
                                    <tr class="font-bold text-gray-900">
                                        <td colspan="4" class="px-4 py-4 text-right text-lg">Total:</td>
                                        <td id="detail-products-total" class="px-4 py-4 text-right text-xl text-gray-900"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="detailError" class="hidden text-center py-12">
                    <div class="text-red-500 mb-4">
                        <i class="fa-solid fa-exclamation-circle text-6xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2">Terjadi Kesalahan</h4>
                    <p class="text-gray-600" id="error-message"></p>
                </div>

                <div class="mt-6 flex justify-end">
                    <button id="closeDetailModalBtn"
                        class="px-6 py-3 bg-gray-800 text-white font-semibold rounded-md hover:shadow transition-all">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="deleteModal" class="fixed inset-0 bg-black/60 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-6 border w-96 shadow rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-md bg-gray-100">
                    <i class="fa-solid fa-exclamation-triangle text-gray-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mt-5">Konfirmasi Hapus</h3>
                <div class="mt-4 px-7 py-3">
                    <p class="text-sm text-gray-600">
                        Apakah Anda yakin ingin menghapus transaksi <span id="invoiceNumber" class="font-bold text-gray-800"></span>?
                        <br><br>
                        <span class="text-red-600 font-semibold">Tindakan ini tidak dapat dibatalkan!</span>
                    </p>
                </div>
                <div class="items-center px-4 py-3 flex justify-center space-x-3">
                    <button id="cancelDelete"
                        class="px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white font-semibold rounded-xl hover:shadow-lg transition-all">
                        Batal
                    </button>
                    <button id="confirmDelete"
                        class="px-6 py-3 bg-gradient-to-r from-red-500 to-rose-500 text-white font-semibold rounded-xl hover:shadow-lg transition-all">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const exportButton = document.getElementById('exportButton');
            const deleteModal = document.getElementById('deleteModal');
            const detailModal = document.getElementById('detailModal');
            const cancelDeleteBtn = document.getElementById('cancelDelete');
            const confirmDeleteBtn = document.getElementById('confirmDelete');
            const closeDetailModal = document.getElementById('closeDetailModal');
            const closeDetailModalBtn = document.getElementById('closeDetailModalBtn');
            const invoiceNumberSpan = document.getElementById('invoiceNumber');
            let currentForm = null;

            exportButton.addEventListener('click', function() {
                let table = document.getElementById('historyTable');
                let workbook = XLSX.utils.table_to_book(table, { sheet: "Riwayat" });
                let excelBuffer = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
                saveAs(new Blob([excelBuffer], { type: "application/octet-stream" }), `Riwayat Transaksi - {{ date('Y-m-d') }}.xlsx`);
            });

            document.querySelectorAll('.detail-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const transactionId = this.getAttribute('data-transaction-id');
                    showTransactionDetail(transactionId);
                });
            });

            function showTransactionDetail(transactionId) {
                detailModal.classList.remove('hidden');
                document.getElementById('detailLoading').classList.remove('hidden');
                document.getElementById('detailContent').classList.add('hidden');
                document.getElementById('detailError').classList.add('hidden');

                fetch(`{{ url('/history') }}/${transactionId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            populateTransactionDetail(data.data);
                        } else {
                            showDetailError(data.message || 'Terjadi kesalahan saat memuat data');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showDetailError('Gagal memuat data transaksi');
                    })
                    .finally(() => {
                        document.getElementById('detailLoading').classList.add('hidden');
                    });
            }

            function populateTransactionDetail(transaction) {
                document.getElementById('detail-invoice').textContent = transaction.invoice_number;
                document.getElementById('detail-cashier').textContent = transaction.cashier_name;
                document.getElementById('detail-date').textContent = transaction.date;
                document.getElementById('detail-payment').textContent = transaction.payment_method;
                document.getElementById('detail-total-items').textContent = transaction.total_items + ' item';
                document.getElementById('detail-total-amount').textContent = transaction.total_amount_formatted;
                document.getElementById('detail-products-total').textContent = transaction.total_amount_formatted;

                const productsList = document.getElementById('detail-products-list');
                productsList.innerHTML = '';

                transaction.products.forEach(product => {
                    const row = document.createElement('tr');
                    row.className = 'bg-white border-b hover:bg-gradient-to-r hover:from-indigo-50/50 hover:to-purple-50/50 transition-all';
                    row.innerHTML = `
                        <td class="px-4 py-3 font-medium text-gray-900">${product.name}</td>
                        <td class="px-4 py-3 text-gray-600">${product.category}</td>
                        <td class="px-4 py-3 text-center"><span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full text-xs font-semibold">${product.quantity}</span></td>
                        <td class="px-4 py-3 text-right text-gray-700">${product.price_per_item_formatted}</td>
                        <td class="px-4 py-3 text-right font-bold text-gray-800">${product.subtotal_formatted}</td>
                    `;
                    productsList.appendChild(row);
                });

                document.getElementById('detailContent').classList.remove('hidden');
            }

            function showDetailError(message) {
                document.getElementById('error-message').textContent = message;
                document.getElementById('detailError').classList.remove('hidden');
            }

            [closeDetailModal, closeDetailModalBtn].forEach(btn => {
                btn.addEventListener('click', function() {
                    detailModal.classList.add('hidden');
                });
            });

            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    currentForm = this.closest('.delete-form');
                    const invoiceNumber = this.getAttribute('data-invoice');
                    invoiceNumberSpan.textContent = invoiceNumber;
                    deleteModal.classList.remove('hidden');
                });
            });

            cancelDeleteBtn.addEventListener('click', function() {
                deleteModal.classList.add('hidden');
                currentForm = null;
            });

            confirmDeleteBtn.addEventListener('click', function() {
                if (currentForm) {
                    currentForm.submit();
                }
            });

            [detailModal, deleteModal].forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        if (modal === deleteModal) {
                            currentForm = null;
                        }
                    }
                });
            });

            setTimeout(function() {
                const alerts = document.querySelectorAll('.bg-gradient-to-r');
                alerts.forEach(alert => {
                    if (alert.classList.contains('from-green-50') || alert.classList.contains('from-red-50')) {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                    }
                });
            }, 5000);
        });
    </script>
@endsection