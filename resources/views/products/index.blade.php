@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('page_title', 'Stok Barang & Produk')
@section('page_subtitle', 'Kelola daftar inventaris, cari SKU, filter kategori, dan sesuaikan kuantitas stok secara instan.')

@section('header_actions')
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Produk Baru</span>
    </a>
@endsection

@section('content')
    <!-- Filters & Search bar -->
    <div class="glass-card mb-4" style="padding: 1.25rem;">
        <form action="{{ route('products.index') }}" method="GET" class="filters-row" style="margin-bottom: 0;">
            <!-- Search field -->
            <div class="search-wrapper">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle cx="11" cy="11" r="8" stroke-width="2"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"></line>
                </svg>
                <input type="text" name="search" class="form-control" placeholder="Cari nama produk, SKU, atau deskripsi..." value="{{ request('search') }}">
            </div>

            <!-- Category Filter -->
            <select name="category_id" class="form-control filter-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <!-- Stock Status Filter -->
            <select name="stock_status" class="form-control filter-select">
                <option value="">Semua Status Stok</option>
                <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>In Stock (Tersedia)</option>
                <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Low Stock (Hampir Habis)</option>
                <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock (Habis)</option>
            </select>

            <!-- Filter Buttons -->
            <button type="submit" class="btn btn-secondary flex-align-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                <span>Filter</span>
            </button>
            
            @if(request()->anyFilled(['search', 'category_id', 'stock_status']))
                <a href="{{ route('products.index') }}" class="btn btn-secondary" style="background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.15); color: var(--status-danger);">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Products Table Card -->
    <div class="glass-card">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">SKU</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th style="text-align: center;">Kuantitas</th>
                        <th>Status Stok</th>
                        <th style="text-align: right; width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td style="font-family: monospace; font-weight: bold; color: var(--color-text-title);">
                                {{ $product->sku }}
                            </td>
                            <td>
                                <div class="flex-align-center gap-10">
                                    <div class="image-preview" style="width: 36px; height: 36px; border-radius: 6px; flex-shrink: 0; background: rgba(15, 23, 42, 0.9);">
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-text-muted);"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                                        @endif
                                    </div>
                                    <a href="{{ route('products.show', $product->id) }}" style="font-weight: 600; color: var(--color-text-title); hover:underline;">
                                        {{ $product->name }}
                                    </a>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->supplier->name ?? '-' }}</td>
                            <td style="font-size: 0.85rem;">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                            <td style="font-size: 0.85rem; font-weight: 500; color: var(--color-primary);">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td style="text-align: center; font-weight: 700; color: var(--color-text-title); font-size: 1.05rem;">
                                {{ $product->quantity }}
                            </td>
                            <td>
                                @if($product->stock_status === 'In Stock')
                                    <span class="badge badge-success">In Stock</span>
                                @elseif($product->stock_status === 'Low Stock')
                                    <span class="badge badge-warning">Low Stock</span>
                                @else
                                    <span class="badge badge-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="flex-align-center gap-10" style="justify-content: flex-end;">
                                    <!-- Quick stock adjust button -->
                                    <button onclick="openAdjustModal({{ $product->id }}, '{{ $product->name }}', {{ $product->quantity }})" class="btn btn-secondary btn-sm flex-align-center" title="Penyesuaian Stok Cepat" style="background: rgba(6, 182, 212, 0.08); border-color: rgba(6, 182, 212, 0.15); color: var(--color-cyan);">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                                    </button>
                                    
                                    <!-- Edit -->
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary btn-sm" title="Edit Produk">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini? Semua riwayat mutasi produk ini juga akan terhapus.');" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary btn-sm btn-logout" style="border: 1px solid var(--border-glass);" title="Hapus Produk">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; color: var(--color-text-muted); padding: 3rem;">
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Custom Pagination -->
        <div class="pagination-wrapper">
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">
                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
            </span>
            <div style="display: flex; gap: 8px;">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <!-- Quick Stock Adjustment Overlay Modal -->
    <div id="adjustModal" class="modal-overlay">
        <div class="glass-card modal-content">
            <div class="modal-header">
                <h3>Penyesuaian Stok Cepat</h3>
                <button onclick="closeAdjustModal()" class="modal-close">&times;</button>
            </div>
            <div style="margin-bottom: 1rem; padding: 0.75rem; border-radius: 8px; background: rgba(6, 182, 212, 0.05); border: 1px solid rgba(6, 182, 212, 0.15);">
                <p style="font-size: 0.85rem; color: var(--color-text-muted);">Produk:</p>
                <h4 id="modalProdName" style="color: var(--color-text-title); font-size: 1.05rem;">-</h4>
                <p style="font-size: 0.85rem; color: var(--color-text-muted); margin-top: 5px;">Stok Saat Ini: <strong id="modalProdQty" style="color: var(--color-primary); font-size: 1rem;">0</strong> unit</p>
            </div>
            
            <form id="adjustForm" action="" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Tipe Transaksi</label>
                    <div style="display: flex; gap: 1rem; margin-top: 0.25rem;">
                        <label class="flex-align-center" style="cursor: pointer; font-size: 0.9rem; color: var(--status-success);">
                            <input type="radio" name="type" value="in" checked style="accent-color: var(--status-success); width: 18px; height: 18px;" onchange="updateReasonPlaceholder('in')">
                            <span style="margin-left: 5px;">Stok Masuk (+)</span>
                        </label>
                        <label class="flex-align-center" style="cursor: pointer; font-size: 0.9rem; color: var(--status-danger);">
                            <input type="radio" name="type" value="out" style="accent-color: var(--status-danger); width: 18px; height: 18px;" onchange="updateReasonPlaceholder('out')">
                            <span style="margin-left: 5px;">Stok Keluar (-)</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="modalQtyField" class="form-label">Kuantitas Penyesuaian</label>
                    <input type="number" id="modalQtyField" name="quantity" class="form-control" min="1" value="1" required>
                </div>

                <div class="form-group">
                    <label for="modalReasonField" class="form-label">Alasan / Catatan</label>
                    <input type="text" id="modalReasonField" name="reason" class="form-control" placeholder="Contoh: Pembelian barang baru dari supplier" required>
                </div>

                <div class="flex-between mt-6">
                    <button type="button" onclick="closeAdjustModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function openAdjustModal(id, name, currentQty) {
        document.getElementById('modalProdName').innerText = name;
        document.getElementById('modalProdQty').innerText = currentQty;
        
        // Update URL form action
        const form = document.getElementById('adjustForm');
        form.action = `/products/${id}/adjust`;
        
        // Reset fields
        document.getElementById('modalQtyField').value = 1;
        document.getElementById('modalReasonField').value = '';
        
        updateReasonPlaceholder('in');
        
        // Show modal
        document.getElementById('adjustModal').classList.add('active');
    }

    function closeAdjustModal() {
        document.getElementById('adjustModal').classList.remove('active');
    }

    function updateReasonPlaceholder(type) {
        const reasonInput = document.getElementById('modalReasonField');
        if (type === 'in') {
            reasonInput.placeholder = "Contoh: Pembelian barang baru / Retur dari pelanggan";
        } else {
            reasonInput.placeholder = "Contoh: Penjualan barang / Retur ke supplier / Barang rusak";
        }
    }
    
    // Close modal on click outside modal-content
    window.onclick = function(event) {
        const modal = document.getElementById('adjustModal');
        if (event.target == modal) {
            closeAdjustModal();
        }
    }
</script>
@endsection
