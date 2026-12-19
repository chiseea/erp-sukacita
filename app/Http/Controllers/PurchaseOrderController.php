<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Supplier;
use App\Support\ErpNotificationSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseOrderController extends Controller
{
    // Menampilkan daftar Purchase Order
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with([
            'supplier',
            'purchaseRequest',
            'details.product',
            'creator'
        ])
            ->orderBy('po_id', 'desc')
            ->paginate(10);

        return view('purchase-orders.index', compact('purchaseOrders'));
    }

    // Form tambah PO
    public function create()
    {
        // Hanya PR Approved yang belum memiliki PO
        $purchaseRequests = PurchaseRequest::with('details.product')
            ->where('status', 'Approved')
            ->whereDoesntHave('purchaseOrders')
            ->orderBy('pr_id', 'desc')
            ->get();

        $suppliers = Supplier::orderBy('supplier_name')->get();

        $prProductMap = $purchaseRequests->mapWithKeys(function ($pr) {
            return [
                $pr->pr_id => $pr->details->map(function ($detail) {
                    return [
                        'product_id' => $detail->product_id,
                        'product_name' => $detail->product->product_name,
                        'requested_quantity' => $detail->requested_quantity,
                    ];
                })->values()
            ];
        });

        return view('purchase-orders.create', compact(
            'purchaseRequests',
            'suppliers',
            'prProductMap'
        ));
    }

    // Menyimpan PO baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'po_date' => 'required|date',
            'supplier_id' => 'required|exists:supplier,supplier_id',
            'pr_id' => 'required|exists:purchase_request,pr_id',

            'products' => 'required|array|min:1',
            'products.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:product,product_id'
            ],
            'products.*.ordered_quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        $purchaseOrder = DB::transaction(function () use ($validated) {
            $pr = PurchaseRequest::with('details')
                ->lockForUpdate()
                ->findOrFail($validated['pr_id']);

            if ($pr->status !== 'Approved') {
                throw ValidationException::withMessages([
                    'pr_id' => 'Purchase Request belum disetujui Purchasing.'
                ]);
            }

            if ($pr->purchaseOrders()->exists()) {
                throw ValidationException::withMessages([
                    'pr_id' => 'Purchase Request ini sudah memiliki Purchase Order.'
                ]);
            }

            $requestedProducts = $pr->details->keyBy('product_id');

            if ($requestedProducts->isEmpty()) {
                throw ValidationException::withMessages([
                    'products' => 'Purchase Request belum memiliki detail produk.'
                ]);
            }

            foreach ($validated['products'] as $item) {
                $productId = $item['product_id'];

                if (!$requestedProducts->has($productId)) {
                    throw ValidationException::withMessages([
                        'products' => 'Produk yang dipesan harus berasal dari PR yang dipilih.'
                    ]);
                }

                if ($item['ordered_quantity'] > $requestedProducts[$productId]->requested_quantity) {
                    throw ValidationException::withMessages([
                        'products' => 'Jumlah pesanan tidak boleh melebihi jumlah permintaan PR.'
                    ]);
                }
            }

            if (count($validated['products']) !== $requestedProducts->count()) {
                throw ValidationException::withMessages([
                    'products' => 'Semua produk dalam PR harus dimasukkan ke PO.'
                ]);
            }

            $purchaseOrder = PurchaseOrder::create([
                'po_date' => $validated['po_date'],
                'supplier_id' => $validated['supplier_id'],
                'pr_id' => $validated['pr_id'],
                'status' => 'Approved',
                'created_by' => auth()->id(),
                'approved_by' => auth()->id(),
            ]);

            $purchaseOrder->details()->createMany($validated['products']);

            return $purchaseOrder;
        });

        // Notifikasi PO baru yang langsung disetujui
        ErpNotificationSender::toRoles(
            ['manager', 'admin', 'purchasing'],
            'po_created_' . $purchaseOrder->po_id,
            'Purchase Order Baru',
            'Purchase Order PO-' . $purchaseOrder->po_id
                . ' berhasil dibuat dan disetujui.',
            'success',
            route('purchase-orders.index', [], false)
        );

        return redirect()
            ->route('purchase-orders.index')
            ->with('success', 'Purchase Order berhasil dibuat dan disetujui.');
    }

    // Form edit PO Pending atau Approved yang belum memiliki Goods Receipt
    public function edit($id)
    {
        $purchaseOrder = PurchaseOrder::with([
            'details.product',
            'purchaseRequest.details.product',
            'goodsReceipts'
        ])->findOrFail($id);

        if (!in_array($purchaseOrder->status, ['Pending', 'Approved'], true)) {
            return redirect()->route('purchase-orders.index')
                ->with('error', 'Status PO tidak mengizinkan revisi.');
        }

        if ($purchaseOrder->goodsReceipts->isNotEmpty()) {
            return redirect()->route('purchase-orders.index')
                ->with('error', 'PO tidak dapat direvisi karena sudah memiliki Goods Receipt.');
        }

        $suppliers = Supplier::orderBy('supplier_name')->get();

        return view('purchase-orders.edit', compact(
            'purchaseOrder',
            'suppliers'
        ));
    }

    // Memperbarui PO Pending atau Approved yang belum memiliki Goods Receipt
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'po_date' => 'required|date',
            'supplier_id' => 'required|exists:supplier,supplier_id',

            'products' => 'required|array|min:1',
            'products.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:product,product_id'
            ],
            'products.*.ordered_quantity' => 'required|integer|min:1',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $id) {
            $purchaseOrder = PurchaseOrder::with('details')
                ->lockForUpdate()
                ->findOrFail($id);

            if (!in_array($purchaseOrder->status, ['Pending', 'Approved'], true)) {
                throw ValidationException::withMessages([
                    'po_id' => 'Status PO tidak mengizinkan revisi.'
                ]);
            }

            // Pastikan PO belum memiliki penerimaan barang
            if ($purchaseOrder->goodsReceipts()->exists()) {
                throw ValidationException::withMessages([
                    'po_id' => 'PO tidak dapat direvisi karena sudah memiliki Goods Receipt.'
                ]);
            }

            $pr = PurchaseRequest::with('details')
                ->lockForUpdate()
                ->findOrFail($purchaseOrder->pr_id);

            if ($pr->status !== 'Approved') {
                throw ValidationException::withMessages([
                    'pr_id' => 'Purchase Request belum disetujui.'
                ]);
            }

            $requestedProducts = $pr->details->keyBy('product_id');

            if ($requestedProducts->isEmpty()) {
                throw ValidationException::withMessages([
                    'products' => 'Purchase Request belum memiliki detail produk.'
                ]);
            }

            foreach ($validated['products'] as $item) {
                $productId = $item['product_id'];

                if (!$requestedProducts->has($productId)) {
                    throw ValidationException::withMessages([
                        'products' => 'Produk tidak sesuai dengan Purchase Request.'
                    ]);
                }

                if ($item['ordered_quantity'] > $requestedProducts[$productId]->requested_quantity) {
                    throw ValidationException::withMessages([
                        'products' => 'Jumlah pesanan melebihi jumlah yang diminta dalam PR.'
                    ]);
                }
            }

            if (count($validated['products']) !== $requestedProducts->count()) {
                throw ValidationException::withMessages([
                    'products' => 'Semua produk dari Purchase Request harus dimasukkan.'
                ]);
            }

            $purchaseOrder->update([
                'po_date' => $validated['po_date'],
                'supplier_id' => $validated['supplier_id'],
            ]);

            // Ganti detail PO dengan detail hasil revisi
            $purchaseOrder->details()->delete();

            $purchaseOrder->details()->createMany($validated['products']);
        });

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Purchase Order berhasil direvisi.');
    }

    // Menghapus PO lama yang masih Pending
    public function destroy($id)
    {
        $purchaseOrder = PurchaseOrder::with('goodsReceipts')
            ->findOrFail($id);

        if ($purchaseOrder->status !== 'Pending') {
            return redirect()->route('purchase-orders.index')
                ->with('error', 'Hanya PO Pending yang bisa dihapus.');
        }

        if ($purchaseOrder->goodsReceipts->isNotEmpty()) {
            return redirect()->route('purchase-orders.index')
                ->with('error', 'PO tidak dapat dihapus karena sudah memiliki Goods Receipt.');
        }

        DB::transaction(function () use ($purchaseOrder) {
            $purchaseOrder->details()->delete();
            $purchaseOrder->delete();
        });

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Purchase Order berhasil dihapus.');
    }
}
