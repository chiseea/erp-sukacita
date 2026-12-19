<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. KPI: RINGKASAN BISNIS
        // ==========================================

        $totalRevenue = DB::table('invoice')
            ->where('status', 'Paid')
            ->sum('total_amount');

        $totalSalesOrders = DB::table('sales_order')->count();

        $totalProducts = DB::table('product')->count();

        $unpaidInvoices = DB::table('invoice')
            ->where('status', 'Unpaid')
            ->count();

        $approvedPurchaseOrders = DB::table('purchase_order')
            ->where('status', 'Approved')
            ->count();


        // ==========================================
        // 2. REVENUE PER BULAN
        // ==========================================

        $revenueQuery = DB::table('invoice')
            ->selectRaw('
                MONTH(invoice_date) as month,
                SUM(total_amount) as total
            ')
            ->where('status', 'Paid')
            ->whereYear('invoice_date', now()->year)
            ->groupByRaw('MONTH(invoice_date)')
            ->pluck('total', 'month');

        $monthlyRevenue = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyRevenue[] = (float) ($revenueQuery[$month] ?? 0);
        }


        // ==========================================
        // 3. TOP 5 PRODUCTS ISSUED
        // ==========================================

        $soProductPrices = DB::table('sales_order_detail')
            ->select(
                'so_id',
                'product_id',
                DB::raw('MAX(unit_price) as unit_price')
            )
            ->groupBy('so_id', 'product_id');

        $topSellingProducts = DB::table('goods_issue_detail as gid')
            ->join('goods_issue as gi', 'gid.issue_id', '=', 'gi.issue_id')
            ->join('product', 'gid.product_id', '=', 'product.product_id')
            ->leftJoinSub(
                $soProductPrices,
                'so_prices',
                function ($join) {
                    $join->on('so_prices.so_id', '=', 'gi.so_id')
                        ->on('so_prices.product_id', '=', 'gid.product_id');
                }
            )
            ->whereIn('gi.status', ['Issued', 'Posted'])
            ->select(
                'product.product_id',
                'product.product_name',
                DB::raw('SUM(gid.issued_quantity) as total_quantity'),
                DB::raw('
                    SUM(
                        gid.issued_quantity *
                        COALESCE(so_prices.unit_price, 0)
                    ) as total_sales
                ')
            )
            ->groupBy('product.product_id', 'product.product_name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();


        // ==========================================
        // 4. INVENTORY STOCK OVERVIEW
        // ==========================================

        $inventoryChartSummary = DB::table('inventory')
            ->selectRaw('
                COALESCE(SUM(available_stock), 0) as total_available,
                COALESCE(SUM(reserved_stock), 0) as total_reserved
            ')
            ->first();

        $inventoryOverview = DB::table('inventory')
            ->join(
                'product',
                'inventory.product_id',
                '=',
                'product.product_id'
            )
            ->select(
                'product.product_name',
                'inventory.stock_on_hand',
                'inventory.reserved_stock',
                'inventory.available_stock'
            )
            ->orderBy('inventory.available_stock')
            ->limit(5)
            ->get();


        // ==========================================
        // 5. MONTHLY PURCHASING PERFORMANCE
        // ==========================================

        $purchaseQuery = DB::table('purchase_order')
            ->join(
                'po_detail',
                'purchase_order.po_id',
                '=',
                'po_detail.po_id'
            )
            ->selectRaw('
                MONTH(purchase_order.po_date) as month,
                SUM(
                    po_detail.ordered_quantity *
                    po_detail.unit_price
                ) as total
            ')
            ->where('purchase_order.status', 'Approved')
            ->whereYear('purchase_order.po_date', now()->year)
            ->groupByRaw('MONTH(purchase_order.po_date)')
            ->pluck('total', 'month');

        $monthlyPurchases = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyPurchases[] = (float) ($purchaseQuery[$month] ?? 0);
        }


        // ==========================================
        // 6. BATCH EXPIRATION MONITORING
        // ==========================================

        $expiringBatches = DB::table('product_batch_lot')
            ->join(
                'product',
                'product_batch_lot.product_id',
                '=',
                'product.product_id'
            )
            ->select(
                'product_batch_lot.batch_lot_id',
                'product_batch_lot.batch_number',
                'product_batch_lot.receipt_date',
                'product_batch_lot.expiration_date',
                'product_batch_lot.remaining_quantity',
                'product_batch_lot.expiration_status',
                'product.product_name'
            )
            ->whereNotNull('product_batch_lot.expiration_date')
            ->where('product_batch_lot.remaining_quantity', '>', 0)
            ->orderBy('product_batch_lot.expiration_date')
            ->limit(5)
            ->get();

        $expiredBatchCount = DB::table('product_batch_lot')
            ->whereNotNull('expiration_date')
            ->where('remaining_quantity', '>', 0)
            ->whereDate('expiration_date', '<', now()->toDateString())
            ->count();

        $nearExpiryBatchCount = DB::table('product_batch_lot')
            ->whereNotNull('expiration_date')
            ->where('remaining_quantity', '>', 0)
            ->whereBetween('expiration_date', [
                now()->toDateString(),
                now()->addDays(30)->toDateString()
            ])
            ->count();


        // ==========================================
        // 7. LIMA SALES ORDER TERBARU
        // ==========================================

        $recentSalesOrders = DB::table('sales_order')
            ->leftJoin(
                'customer',
                'sales_order.customer_id',
                '=',
                'customer.customer_id'
            )
            ->select(
                'sales_order.so_id',
                'sales_order.order_date',
                'sales_order.status',
                'customer.customer_name'
            )
            ->orderByDesc('sales_order.order_date')
            ->orderByDesc('sales_order.so_id')
            ->limit(5)
            ->get();


        // ==========================================
        // 8. INVENTORY FORECASTING
        // MOVING AVERAGE 3 BULAN
        // ==========================================

        $goodsIssueSummary = DB::table('goods_issue_detail as gid')
            ->join('goods_issue as gi', 'gid.issue_id', '=', 'gi.issue_id')
            ->select(
                'gid.product_id',
                DB::raw('SUM(gid.issued_quantity) as total_issued')
            )
            ->whereIn('gi.status', ['Issued', 'Posted'])
            ->groupBy('gid.product_id');

        $forecastOverview = DB::table('inventory')
            ->join(
                'product',
                'inventory.product_id',
                '=',
                'product.product_id'
            )
            ->leftJoinSub(
                $goodsIssueSummary,
                'issue_summary',
                function ($join) {
                    $join->on(
                        'inventory.product_id',
                        '=',
                        'issue_summary.product_id'
                    );
                }
            )
            ->select(
                'inventory.product_id',
                'product.product_name',
                'inventory.stock_on_hand',
                'inventory.reserved_stock',
                'inventory.available_stock',
                DB::raw('
                    COALESCE(
                        issue_summary.total_issued,
                        0
                    ) as total_issued
                ')
            )
            ->orderBy('product.product_name')
            ->get();


        // Mengambil tiga bulan kalender terakhir yang sudah selesai.

        $forecastPeriods = collect();

        for ($i = 3; $i >= 1; $i--) {
            $period = now()->startOfMonth()->subMonths($i);

            $forecastPeriods->push([
                'key' => $period->format('Y-m'),
                'label' => $period->translatedFormat('F Y'),
            ]);
        }

        $periodKeys = $forecastPeriods->pluck('key')->all();


        // Mengambil riwayat barang keluar per produk per bulan.

        $historicalUsage = DB::table('goods_issue_detail as gid')
            ->join('goods_issue as gi', 'gid.issue_id', '=', 'gi.issue_id')
            ->selectRaw("
                gid.product_id,
                DATE_FORMAT(gi.issue_date, '%Y-%m') as period,
                SUM(gid.issued_quantity) as total_issued
            ")
            ->whereIn('gi.status', ['Issued', 'Posted'])
            ->whereBetween('gi.issue_date', [
                $forecastPeriods->first()['key'] . '-01',
                now()->startOfMonth()->subDay()->toDateString()
            ])
            ->groupBy('gid.product_id', 'period')
            ->get()
            ->groupBy('product_id');


        // Menghitung Moving Average dan rekomendasi pembelian.

        $forecastReady = true;

        $forecastOverview = $forecastOverview->map(
            function ($product) use (
                $historicalUsage,
                $periodKeys,
                &$forecastReady
            ) {
                $productHistory = $historicalUsage->get(
                    $product->product_id,
                    collect()
                );

                $monthlyUsage = [];

                foreach ($periodKeys as $period) {
                    $record = $productHistory->firstWhere(
                        'period',
                        $period
                    );

                    $monthlyUsage[] = (int) ($record->total_issued ?? 0);
                }

                $productReady = count($monthlyUsage) === 3
                    && count(
                        $productHistory->whereIn('period', $periodKeys)
                    ) === 3;

                if (!$productReady) {
                    $forecastReady = false;
                }

                $averageUsage = $productReady
                    ? array_sum($monthlyUsage) / 3
                    : null;

                $forecastQuantity = $productReady
                    ? (int) ceil($averageUsage)
                    : null;

                $recommendedPurchase = $productReady
                    ? max(
                        0,
                        $forecastQuantity - (int) $product->available_stock
                    )
                    : null;

                $product->monthly_usage = $monthlyUsage;
                $product->average_usage = $averageUsage;
                $product->forecast_quantity = $forecastQuantity;
                $product->recommended_purchase = $recommendedPurchase;
                $product->forecast_ready = $productReady;

                return $product;
            }
        );


        // ==========================================
        // 9. STATUS FORECASTING
        // ==========================================

        $forecastIsSimulation = false;

        $forecastMessage = $forecastReady
            ? 'Prediksi dihitung menggunakan Moving Average 3 bulan.'
            : 'Data historis tiga bulan belum mencukupi untuk '
                . 'menghasilkan prediksi kebutuhan persediaan '
                . 'yang andal.';


        // ==========================================
        // 10. KIRIM DATA KE DASHBOARD
        // ==========================================

        return view('dashboard', compact(
            'totalRevenue',
            'totalSalesOrders',
            'totalProducts',
            'unpaidInvoices',
            'approvedPurchaseOrders',
            'monthlyRevenue',
            'topSellingProducts',
            'inventoryOverview',
            'inventoryChartSummary',
            'monthlyPurchases',
            'expiringBatches',
            'expiredBatchCount',
            'nearExpiryBatchCount',
            'recentSalesOrders',
            'forecastOverview',
            'forecastPeriods',
            'forecastIsSimulation',
            'forecastReady',
            'forecastMessage'
        ));
    }
}
