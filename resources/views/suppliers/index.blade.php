@extends('layouts.app')

@section('title', 'Daftar Supplier')
@section('page_title', 'Pemasok Barang (Suppliers)')
@section('page_subtitle', 'Kelola daftar kontak perusahaan penyuplai produk dan barang inventaris Anda.')

@section('content')
    <div class="dashboard-layout" style="grid-template-columns: 1fr 2fr;">
        <!-- Left Side: Add Supplier Form -->
        <div class="glass-card" style="height: fit-content;">
            <h3 id="formTitle" style="font-size: 1.15rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.75rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span id="formTitleText">Supplier Baru</span>
            </h3>
            
            <form id="supplierForm" action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <input type="hidden" id="methodField" name="_method" value="POST">
                
                <div class="form-group">
                    <label for="name" class="form-label">Nama Perusahaan / Supplier *</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: PT. Global Tech Indonesia" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email Kontak</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Contoh: sales@globaltech.co.id">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Nomor Telepon / WhatsApp</label>
                    <input type="text" id="phone" name="phone" class="form-control" placeholder="Contoh: 0812-3456-789">
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Alamat Kantor / Gudang</label>
                    <textarea id="address" name="address" class="form-control" placeholder="Tuliskan alamat lengkap supplier..." rows="3"></textarea>
                </div>

                <div class="flex-between mt-6" style="border-top: 1px solid var(--border-glass); padding-top: 1.25rem;">
                    <button type="button" id="btnReset" onclick="resetForm()" class="btn btn-secondary" style="display: none;">Batal</button>
                    <div style="flex-grow: 1; text-align: right;">
                        <button type="submit" id="btnSubmit" class="btn btn-primary">Simpan Supplier</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right Side: Suppliers Table List -->
        <div class="glass-card">
            <h3 style="font-size: 1.15rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-secondary);"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Daftar Supplier Terdaftar
            </h3>
            
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama Supplier</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th style="text-align: center;">Jumlah Produk</th>
                            <th style="text-align: right; width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td style="font-weight: 600; color: var(--color-text-title);">
                                    {{ $supplier->name }}
                                </td>
                                <td style="font-size: 0.85rem;">
                                    @if($supplier->email)
                                        <a href="mailto:{{ $supplier->email }}" style="color: var(--color-cyan); hover:underline;">
                                            {{ $supplier->email }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td style="font-size: 0.85rem; color: var(--color-text-light);">
                                    {{ $supplier->phone ?? '-' }}
                                </td>
                                <td style="font-size: 0.85rem; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $supplier->address }}">
                                    {{ $supplier->address ?? '-' }}
                                </td>
                                <td style="text-align: center; font-weight: 600;">
                                    <span class="badge badge-success" style="background: rgba(6, 182, 212, 0.08); border-color: rgba(6, 182, 212, 0.15); color: var(--color-cyan);">
                                        {{ $supplier->products_count }} item
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div class="flex-align-center gap-10" style="justify-content: flex-end;">
                                        <!-- Edit inline button -->
                                        <button onclick="editSupplier({{ $supplier->id }}, '{{ $supplier->name }}', '{{ $supplier->email }}', '{{ $supplier->phone }}', '{{ addslashes($supplier->address) }}')" class="btn btn-secondary btn-sm" title="Edit Supplier">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                        </button>
                                        
                                        <!-- Delete -->
                                        <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier ini? Hubungan supplier pada produk-produk terkait akan diatur menjadi kosong (NULL).');" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-secondary btn-sm btn-logout" style="border: 1px solid var(--border-glass);" title="Hapus Supplier">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--color-text-muted); padding: 2.5rem;">
                                    Belum ada supplier terdaftar.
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
    function editSupplier(id, name, email, phone, address) {
        // Change Form properties to Update mode
        const form = document.getElementById('supplierForm');
        form.action = `/suppliers/${id}`;
        
        document.getElementById('methodField').value = 'PUT';
        document.getElementById('name').value = name;
        document.getElementById('email').value = email === 'null' ? '' : email;
        document.getElementById('phone').value = phone === 'null' ? '' : phone;
        document.getElementById('address').value = address === 'null' ? '' : address;
        
        document.getElementById('formTitleText').innerText = "Edit Supplier";
        document.getElementById('btnSubmit').innerText = "Perbarui Supplier";
        
        // Show Cancel button
        document.getElementById('btnReset').style.display = 'inline-block';
        
        // Focus on name input
        document.getElementById('name').focus();
    }

    function resetForm() {
        const form = document.getElementById('supplierForm');
        form.action = "{{ route('suppliers.store') }}";
        
        document.getElementById('methodField').value = 'POST';
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('address').value = '';
        
        document.getElementById('formTitleText').innerText = "Supplier Baru";
        document.getElementById('btnSubmit').innerText = "Simpan Supplier";
        
        // Hide Cancel button
        document.getElementById('btnReset').style.display = 'none';
    }
</script>
@endsection
