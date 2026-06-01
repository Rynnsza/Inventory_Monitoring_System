<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // List produk dengan pencarian dan filter
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // 1. Filter Pencarian (SKU, Nama)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 2. Filter Kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // 3. Filter Status Stok
        if ($request->filled('stock_status')) {
            $status = $request->input('stock_status');
            if ($status === 'out_of_stock') {
                $query->where('quantity', '<=', 0);
            } elseif ($status === 'low_stock') {
                $query->where('quantity', '>', 0)
                      ->whereColumn('quantity', '<=', 'min_quantity');
            } elseif ($status === 'in_stock') {
                $query->whereColumn('quantity', '>', 'min_quantity');
            }
        }

        $products = $query->orderBy('name', 'asc')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name', 'asc')->get();
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    // Tampilkan detail produk dan riwayat mutasi
    public function show(Product $product)
    {
        $product->load(['category', 'supplier']);
        $movements = StockMovement::with('user')
            ->where('product_id', $product->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('products.show', compact('product', 'movements'));
    }

    // Form tambah produk
    public function create()
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $suppliers = Supplier::orderBy('name', 'asc')->get();
        return view('products.create', compact('categories', 'suppliers'));
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'min_quantity' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'], // Maks 2MB
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'name' => $request->name,
            'sku' => strtoupper($request->sku),
            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,
            'quantity' => $request->quantity,
            'min_quantity' => $request->min_quantity,
            'purchase_price' => $request->purchase_price,
            'selling_price' => $request->selling_price,
            'description' => $request->description,
            'image_path' => $imagePath,
        ]);

        // Catat mutasi awal jika jumlah stok > 0
        if ($product->quantity > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $product->quantity,
                'reason' => 'Saldo awal stok saat pembuatan produk',
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Form edit produk
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $suppliers = Supplier::orderBy('name', 'asc')->get();
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    // Update data produk
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku,' . $product->id],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'min_quantity' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $product->image_path;
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'sku' => strtoupper($request->sku),
            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,
            'min_quantity' => $request->min_quantity,
            'purchase_price' => $request->purchase_price,
            'selling_price' => $request->selling_price,
            'description' => $request->description,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // Hapus produk
    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    // Sesuaikan Stok (Stock In / Stock Out) secara cepat
    public function adjustStock(Request $request, Product $product)
    {
        $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $type = $request->input('type');
        $qty = $request->input('quantity');
        $reason = $request->input('reason');

        if ($type === 'out' && $product->quantity < $qty) {
            return back()->withErrors(['quantity' => 'Stok produk tidak mencukupi untuk melakukan penyesuaian keluar.']);
        }

        // Update kuantitas produk
        if ($type === 'in') {
            $product->increment('quantity', $qty);
        } else {
            $product->decrement('quantity', $qty);
        }

        // Catat riwayat mutasi
        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => $type,
            'quantity' => $qty,
            'reason' => $reason,
        ]);

        $action = $type === 'in' ? 'penambahan' : 'pengurangan';
        return back()->with('success', "Berhasil mencatat {$action} stok sebanyak {$qty} unit.");
    }
}
