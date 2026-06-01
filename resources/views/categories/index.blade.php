@extends('layouts.app')

@section('title', 'Kategori Produk')
@section('page_title', 'Kategori Barang')
@section('page_subtitle', 'Kelola departemen dan klasifikasi barang untuk pengorganisasian stok.')

@section('content')
    <div class="dashboard-layout" style="grid-template-columns: 1fr 2fr;">
        <!-- Left Side: Add Category Form -->
        <div class="glass-card" style="height: fit-content;">
            <h3 id="formTitle" style="font-size: 1.15rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.75rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span id="formTitleText">Kategori Baru</span>
            </h3>
            
            <form id="categoryForm" action="{{ route('categories.store') }}" method="POST">
                @csrf
                <input type="hidden" id="methodField" name="_method" value="POST">
                
                <div class="form-group">
                    <label for="name" class="form-label">Nama Kategori *</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: Alat Tulis Kantor" required>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi Singkat</label>
                    <textarea id="description" name="description" class="form-control" placeholder="Tuliskan keterangan detail kategori..." rows="4"></textarea>
                </div>

                <div class="flex-between mt-6" style="border-top: 1px solid var(--border-glass); padding-top: 1.25rem;">
                    <button type="button" id="btnReset" onclick="resetForm()" class="btn btn-secondary" style="display: none;">Batal</button>
                    <div style="flex-grow: 1; text-align: right;">
                        <button type="submit" id="btnSubmit" class="btn btn-primary">Simpan Kategori</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right Side: Categories Table List -->
        <div class="glass-card">
            <h3 style="font-size: 1.15rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-secondary);"><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/></svg>
                Daftar Kategori Terdaftar
            </h3>
            
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th style="text-align: center;">Jumlah Produk</th>
                            <th style="text-align: right; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td style="font-weight: 600; color: var(--color-text-title);">
                                    {{ $category->name }}
                                </td>
                                <td style="font-family: monospace; font-size: 0.85rem; color: var(--color-cyan);">
                                    {{ $category->slug }}
                                </td>
                                <td style="font-size: 0.85rem; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $category->description }}">
                                    {{ $category->description ?? '-' }}
                                </td>
                                <td style="text-align: center; font-weight: 600;">
                                    <span class="badge badge-success" style="background: rgba(99, 102, 241, 0.08); border-color: rgba(99, 102, 241, 0.15); color: var(--color-secondary);">
                                        {{ $category->products_count }} item
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div class="flex-align-center gap-10" style="justify-content: flex-end;">
                                        <!-- Edit inline button -->
                                        <button onclick="editCategory({{ $category->id }}, '{{ $category->name }}', '{{ addslashes($category->description) }}')" class="btn btn-secondary btn-sm" title="Edit Kategori">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                        </button>
                                        
                                        <!-- Delete -->
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua produk di bawah kategori ini juga akan terhapus.');" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-secondary btn-sm btn-logout" style="border: 1px solid var(--border-glass);" title="Hapus Kategori">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--color-text-muted); padding: 2.5rem;">
                                    Belum ada kategori barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function editCategory(id, name, description) {
        // Change Form properties to Update mode
        const form = document.getElementById('categoryForm');
        form.action = `/categories/${id}`;
        
        document.getElementById('methodField').value = 'PUT';
        document.getElementById('name').value = name;
        document.getElementById('description').value = description;
        
        document.getElementById('formTitleText').innerText = "Edit Kategori";
        document.getElementById('btnSubmit').innerText = "Perbarui Kategori";
        
        // Show Cancel button
        document.getElementById('btnReset').style.display = 'inline-block';
        
        // Focus on name input
        document.getElementById('name').focus();
    }

    function resetForm() {
        const form = document.getElementById('categoryForm');
        form.action = "{{ route('categories.store') }}";
        
        document.getElementById('methodField').value = 'POST';
        document.getElementById('name').value = '';
        document.getElementById('description').value = '';
        
        document.getElementById('formTitleText').innerText = "Kategori Baru";
        document.getElementById('btnSubmit').innerText = "Simpan Kategori";
        
        // Hide Cancel button
        document.getElementById('btnReset').style.display = 'none';
    }
</script>
@endsection
