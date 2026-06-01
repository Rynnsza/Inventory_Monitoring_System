@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page_title', 'Perbarui Informasi Produk')
@section('page_subtitle', 'Ubah detail data produk, harga jual/beli, deskripsi, atau foto produk dalam inventaris.')

@section('header_actions')
    <a href="{{ route('products.show', $product->id) }}" class="btn btn-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        <span>Batal</span>
    </a>
@endsection

@section('content')
    <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Nama Produk -->
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap Produk *</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: Laptop Asus ROG Strix" value="{{ old('name', $product->name) }}" required>
                </div>

                <!-- SKU / Kode Barang -->
                <div class="form-group">
                    <label for="sku" class="form-label">Kode SKU Produk *</label>
                    <input type="text" id="sku" name="sku" class="form-control" placeholder="Contoh: ELE-ASU-001" value="{{ old('sku', $product->sku) }}" required style="text-transform: uppercase;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Kategori -->
                <div class="form-group">
                    <label for="category_id" class="form-label">Kategori *</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="" disabled>Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Supplier -->
                <div class="form-group">
                    <label for="supplier_id" class="form-label">Supplier / Pemasok</label>
                    <select id="supplier_id" name="supplier_id" class="form-control">
                        <option value="" selected>Pilih Supplier (Opsional)</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Stok Saat Ini (Kuantitas) - Tidak Bisa Diedit Langsung (Gunakan Mutasi) -->
                <div class="form-group">
                    <label class="form-label">Stok Saat Ini (Kuantitas)</label>
                    <input type="text" class="form-control" value="{{ $product->quantity }}" disabled style="background: rgba(15, 23, 42, 0.3); color: var(--color-text-muted);">
                    <small style="color: var(--color-text-muted); font-size: 0.75rem; margin-top: 4px; display: block;">
                        Untuk merubah kuantitas stok barang, harap gunakan menu **Penyesuaian Stok Cepat** di halaman utama produk.
                    </small>
                </div>

                <!-- Batas Stok Minimum -->
                <div class="form-group">
                    <label for="min_quantity" class="form-label">Batas Stok Minimum (Low Stock Alert) *</label>
                    <input type="number" id="min_quantity" name="min_quantity" class="form-control" min="0" value="{{ old('min_quantity', $product->min_quantity) }}" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Harga Beli -->
                <div class="form-group">
                    <label for="purchase_price" class="form-label">Harga Beli (Modal Per Unit) *</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 600; color: var(--color-text-muted); font-size: 0.9rem;">Rp</span>
                        <input type="number" id="purchase_price" name="purchase_price" class="form-control" min="0" value="{{ old('purchase_price', intval($product->purchase_price)) }}" required style="padding-left: 2.5rem;">
                    </div>
                </div>

                <!-- Harga Jual -->
                <div class="form-group">
                    <label for="selling_price" class="form-label">Harga Jual Per Unit *</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 600; color: var(--color-text-muted); font-size: 0.9rem;">Rp</span>
                        <input type="number" id="selling_price" name="selling_price" class="form-control" min="0" value="{{ old('selling_price', intval($product->selling_price)) }}" required style="padding-left: 2.5rem;">
                    </div>
                </div>
            </div>

            <!-- Upload Gambar Produk -->
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label class="form-label">Foto / Gambar Produk</label>
                <div class="image-upload-wrapper">
                    <div id="imagePreviewContainer" class="image-preview" style="width: 80px; height: 80px; border-radius: 8px;">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-text-muted);"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        @endif
                    </div>
                    <div style="flex-grow: 1;">
                        <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                        <small style="color: var(--color-text-muted); font-size: 0.75rem; margin-top: 4px; display: block;">
                            Pilih gambar baru jika ingin mengganti foto yang saat ini terpasang.
                        </small>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="form-group" style="margin-bottom: 2rem;">
                <label for="description" class="form-label">Deskripsi & Spesifikasi Tambahan</label>
                <textarea id="description" name="description" class="form-control" placeholder="Tuliskan spesifikasi produk..." rows="4">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Submit Buttons -->
            <div class="flex-between" style="border-top: 1px solid var(--border-glass); padding-top: 1.5rem;">
                <span style="font-size: 0.85rem; color: var(--color-text-muted);">* Menunjukkan kolom wajib diisi.</span>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    function previewImage(event) {
        const input = event.target;
        const container = document.getElementById('imagePreviewContainer');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                container.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">`;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
