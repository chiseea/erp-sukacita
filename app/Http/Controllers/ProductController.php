<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $products = Product::orderBy('product_id', 'desc')
            ->paginate(10);

        return view('products.index', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        return view('products.create');
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'variation' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock_removal_method' => 'required|in:FIFO,FEFO',
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Form edit produk
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    // Memperbarui produk
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'variation' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock_removal_method' => 'required|in:FIFO,FEFO',
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // Periksa apakah produk sudah memiliki riwayat transaksi
        $hasTransactions =
            $product->salesOrderDetails()->exists() ||
            $product->purchaseRequestDetails()->exists() ||
            $product->purchaseOrderDetails()->exists() ||
            $product->goodsReceiptDetails()->exists() ||
            $product->goodsIssueDetails()->exists() ||
            $product->invoiceDetails()->exists() ||
            $product->batchLots()->exists();

        if ($hasTransactions) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        // Hapus inventory terlebih dahulu jika ada
        if ($product->inventory) {
            $product->inventory->delete();
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
