<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\Product;
use App\Support\ErpNotificationSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseRequestController extends Controller
{
    public function index()
    {
        $purchaseRequests = PurchaseRequest::with([
            'details.product',
            'creator',
            'approver'
        ])
            ->orderBy('pr_id', 'desc')
            ->paginate(10);

        return view('purchase-requests.index', compact('purchaseRequests'));
    }

    public function create()
    {
        $products = Product::orderBy('product_name')->get();

        return view('purchase-requests.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pr_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => [
                'required', 'integer', 'distinct', 'exists:product,product_id'
            ],
            'products.*.requested_quantity' => 'required|integer|min:1',
        ]);

        $purchaseRequest = DB::transaction(function () use ($validated) {
            $purchaseRequest = PurchaseRequest::create([
                'pr_date' => $validated['pr_date'],
                'status' => 'Pending',
                'approval_info' => null,
                'created_by' => auth()->id(),
                'approved_by' => null,
            ]);

            $purchaseRequest->details()->createMany(
                $validated['products']
            );

            return $purchaseRequest;
        });

        // Notifikasi PR baru
        ErpNotificationSender::toRoles(
            ['manager', 'admin', 'purchasing'],
            'pr_created_' . $purchaseRequest->pr_id,
            'Purchase Request Baru',
            'Purchase Request PR-' . $purchaseRequest->pr_id
                . ' berhasil dibuat dan menunggu proses persetujuan.',
            'info',
            route('purchase-requests.index', [], false)
        );

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase Request berhasil dibuat.');
    }

    public function edit(string $id)
    {
        $purchaseRequest = PurchaseRequest::with('details.product')
            ->findOrFail($id);

        if (!in_array($purchaseRequest->status, ['Draft', 'Pending'], true)) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Hanya PR Draft atau Pending yang dapat diedit.');
        }

        $products = Product::orderBy('product_name')->get();

        return view('purchase-requests.edit', compact(
            'purchaseRequest',
            'products'
        ));
    }

    public function update(Request $request, string $id)
    {
        $purchaseRequest = PurchaseRequest::with('details')
            ->findOrFail($id);

        if (!in_array($purchaseRequest->status, ['Draft', 'Pending'], true)) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'PR tidak dapat diperbarui karena sudah diproses.');
        }

        if ($purchaseRequest->purchaseOrders()->exists()) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'PR yang sudah memiliki PO tidak dapat diubah.');
        }

        $validated = $request->validate([
            'pr_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => [
                'required', 'integer', 'distinct', 'exists:product,product_id'
            ],
            'products.*.requested_quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($purchaseRequest, $validated) {
            $purchaseRequest->update([
                'pr_date' => $validated['pr_date'],
            ]);

            $purchaseRequest->details()->delete();

            $purchaseRequest->details()->createMany(
                $validated['products']
            );
        });

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase Request berhasil diperbarui.');
    }

    public function approve(string $id)
    {
        $purchaseRequest = DB::transaction(function () use ($id) {
            $purchaseRequest = PurchaseRequest::with('details')
                ->lockForUpdate()
                ->findOrFail($id);

            if (!in_array($purchaseRequest->status, ['Draft', 'Pending'], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'pr_id' => 'PR ini sudah diproses dan tidak dapat disetujui kembali.',
                ]);
            }

            if ($purchaseRequest->details->isEmpty()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'pr_id' => 'PR belum memiliki detail produk.',
                ]);
            }

            if ($purchaseRequest->purchaseOrders()->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'pr_id' => 'PR sudah memiliki PO.',
                ]);
            }

            $purchaseRequest->update([
                'status' => 'Approved',
                'approved_by' => auth()->id(),
            ]);

            return $purchaseRequest;
        });

        // Notifikasi PR disetujui
        ErpNotificationSender::toRoles(
            ['manager', 'admin', 'purchasing'],
            'pr_approved_' . $purchaseRequest->pr_id,
            'Purchase Request Disetujui',
            'Purchase Request PR-' . $purchaseRequest->pr_id
                . ' telah disetujui.',
            'success',
            route('purchase-requests.index', [], false)
        );

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase Request berhasil disetujui.');
    }

    public function destroy(string $id)
    {
        $purchaseRequest = PurchaseRequest::with('purchaseOrders')
            ->findOrFail($id);

        if (!in_array($purchaseRequest->status, ['Draft', 'Pending'], true)) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'Hanya PR Draft atau Pending yang dapat dihapus.');
        }

        if ($purchaseRequest->purchaseOrders->isNotEmpty()) {
            return redirect()->route('purchase-requests.index')
                ->with('error', 'PR yang sudah memiliki PO tidak dapat dihapus.');
        }

        DB::transaction(function () use ($purchaseRequest) {
            $purchaseRequest->details()->delete();
            $purchaseRequest->delete();
        });

        return redirect()->route('purchase-requests.index')
            ->with('success', 'Purchase Request berhasil dihapus.');
    }
}
