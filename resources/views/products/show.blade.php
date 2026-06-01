@extends('layouts.app')

@section('title', $product->name)
@section('page_title', 'Detail Produk')
@section('page_subtitle', 'Tinjau informasi spesifikasi barang dan riwayat pergerakan stok lengkap.')

@section('header_actions')
    <a href="{{ route('products.index') }}" class="btn btn-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        <span>Kembali</span>
    </a>
    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
        <span>Edit Produk</span>
    </a>
@endsection

@section('content')
    <!-- Product Profile Header -->
    <div class="dashboard-layout" style="grid-template-columns: 1fr 2fr; margin-bottom: 2rem;">
        <!-- Left: Image & Quick Stats -->
        <div class="glass-card" style="text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 300px;">
            <div class="image-preview" style="width: 160px; height: 160px; border-radius: 12px; margin-bottom: 1.5rem; background: rgba(15, 23, 42, 0.9);">
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-text-muted);"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                @endif
            </div>
            
            <h2 style="font-size: 1.3rem; margin-bottom: 4px; font-family: var(--font-title);">{{ $product->name }}</h2>
            <span style="font-family: monospace; font-size: 0.9rem; font-weight: bold; color: var(--color-cyan); margin-bottom: 12px; display: block;">{{ $product->sku }}</span>
            
            <div>
                @if($product->stock_status === 'In Stock')
                    <span class="badge badge-success">In Stock</span>
                @elseif($product->stock_status === 'Low Stock')
                    <span class="badge badge-warning">Low Stock Alert</span>
                @else
                    <span class="badge badge-danger">Out of Stock</span>
                @endif
            </div>
        </div>

        <!-- Right: Specifications and Pricing -->
        <div class="glass-card" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h3 style="font-size: 1.2rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.75rem; margin-bottom: 1.25rem;">
                    Spesifikasi & Informasi Barang
                </h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem 2rem; font-size: 0.95rem;">
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.8rem; text-transform: uppercase;">Kategori</p>
                        <p style="color: var(--color-text-title); font-weight: 600;">{{ $product->category->name }}</p>
                    </div>
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.8rem; text-transform: uppercase;">Pemasok (Supplier)</p>
                        <p style="color: var(--color-text-title); font-weight: 600;">{{ $product->supplier->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.8rem; text-transform: uppercase;">Harga Beli (Modal)</p>
                        <p style="color: var(--color-text-title); font-weight: 600;">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.8rem; text-transform: uppercase;">Harga Jual</p>
                        <p style="color: var(--color-primary); font-weight: 700;">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.8rem; text-transform: uppercase;">Stok Saat Ini</p>
                        <p style="color: var(--color-text-title); font-weight: 700; font-size: 1.2rem;">{{ $product->quantity }} unit</p>
                    </div>
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.8rem; text-transform: uppercase;">Batas Stok Minimum</p>
                        <p style="color: var(--status-warning); font-weight: 600;">{{ $product->min_quantity }} unit</p>
                    </div>
                </div>

                <div style="margin-top: 1.5rem;">
                    <p style="color: var(--color-text-muted); font-size: 0.8rem; text-transform: uppercase;">Deskripsi Barang</p>
                    <p style="color: var(--color-text-light); margin-top: 4px; font-size: 0.9rem;">
                        {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                    </p>
                </div>
            </div>
            
            <!-- Quick warning card if stock level is poor -->
            @if($product->quantity <= $product->min_quantity)
                <div style="margin-top: 1.5rem; padding: 1rem; border-radius: 10px; background: rgba(245, 158, 11, 0.06); border: 1px solid rgba(245, 158, 11, 0.15); display: flex; align-items: center; gap: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span style="font-size: 0.85rem; color: var(--status-warning); font-weight: 500;">
                        @if($product->quantity <= 0)
                            Peringatan: Stok habis. Produk ini tidak lagi tersedia dalam sistem.
                        @else
                            Peringatan: Jumlah stok berada di bawah batas minimum ({{ $product->min_quantity }} unit). Harap lakukan restock pembelian ke supplier.
                        @endif
                    </span>
                </div>
            @endif
        </div>
    </div>

    <!-- Product Stock Movements History Logs -->
    <div class="glass-card">
        <h3 style="margin-bottom: 1.25rem; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
            Riwayat Log Mutasi Stok ({{ $product->name }})
        </h3>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Waktu Transaksi</th>
                        <th>Tipe Penyesuaian</th>
                        <th>Jumlah</th>
                        <th>Alasan / Keterangan</th>
                        <th>Operator</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->format('d F Y, H:i') }} ({{ $movement->created_at->diffForHumans() }})</td>
                            <td>
                                <span class="badge {{ $movement->type === 'in' ? 'badge-success' : 'badge-danger' }}">
                                    Stok {{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td style="font-weight: 600; color: var(--color-text-title);">
                                {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                            </td>
                            <td>{{ $movement->reason }}</td>
                            <td>
                                <span style="font-size: 0.85rem; color: var(--color-primary);">{{ $movement->user->name ?? 'Sistem' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--color-text-muted); padding: 2.5rem;">
                                Belum ada riwayat mutasi stok untuk produk ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">
                Menampilkan {{ $movements->firstItem() ?? 0 }} - {{ $movements->lastItem() ?? 0 }} dari {{ $movements->total() }} log mutasi
            </span>
            <div>
                {{ $movements->links() }}
            </div>
        </div>
    </div>
@endsection
