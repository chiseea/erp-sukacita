
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\GoodsIssueController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.post');

});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// ERP - AUTHENTICATED USERS
// ==========================================

Route::middleware('auth')->group(function () {

 Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

    // Dashboard: seluruh role
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ======================================
    // USER MANAGEMENT - ADMIN
    // ======================================

    Route::middleware('role:manager')->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);

    });


    // ======================================
    // CUSTOMER
    // Admin: kelola
    // Sales dan Manager: lihat
    // ======================================

    Route::middleware('role:admin,sales,manager')->group(function () {

        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/{customer}', [CustomerController::class, 'show'])
            ->whereNumber('customer')
            ->name('customers.show');

    });

    Route::middleware('role:admin')->group(function () {

        Route::get('/customers/create', [CustomerController::class, 'create'])
            ->name('customers.create');

        Route::post('/customers', [CustomerController::class, 'store'])
            ->name('customers.store');

        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])
            ->name('customers.edit');

        Route::match(['put', 'patch'], '/customers/{customer}', [CustomerController::class, 'update'])
            ->name('customers.update');

        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
            ->name('customers.destroy');

    });


    // ======================================
    // SUPPLIER
    // Admin dan Purchasing: kelola
    // Manager: lihat
    // ======================================

    Route::middleware('role:admin,purchasing,manager')->group(function () {

        Route::get('/suppliers', [SupplierController::class, 'index'])
            ->name('suppliers.index');

        Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])
            ->whereNumber('supplier')
            ->name('suppliers.show');

    });

    Route::middleware('role:admin,purchasing')->group(function () {

        Route::get('/suppliers/create', [SupplierController::class, 'create'])
            ->name('suppliers.create');

        Route::post('/suppliers', [SupplierController::class, 'store'])
            ->name('suppliers.store');

        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])
            ->name('suppliers.edit');

        Route::match(['put', 'patch'], '/suppliers/{supplier}', [SupplierController::class, 'update'])
            ->name('suppliers.update');

        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])
            ->name('suppliers.destroy');

    });



    // ======================================
    // PRODUCT
    // Admin: kelola
    // Role lainnya: lihat
    // ======================================

    Route::middleware('role:admin,sales,purchasing,warehouse,manager')->group(function () {

        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

    });

    Route::middleware('role:admin')->group(function () {

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');

    });


// ======================================
// INVENTORY
// Seluruh role dapat melihat
// ======================================

Route::middleware('role:admin,sales,purchasing,warehouse,manager')->group(function () {

    Route::get('/inventories', [InventoryController::class, 'index'])
        ->name('inventories.index');

    Route::get('/inventories/expired', [InventoryController::class, 'expired'])
        ->name('inventories.expired');

});



    // ======================================
    // PURCHASE REQUEST
    // Purchasing: kelola
    // Admin, Warehouse, Manager: lihat
    // ======================================

    Route::middleware('role:admin,purchasing,warehouse,manager')->group(function () {

        Route::get('/purchase-requests', [PurchaseRequestController::class, 'index'])
            ->name('purchase-requests.index');

    });

    Route::middleware('role:purchasing')->group(function () {

        Route::get('/purchase-requests/create', [PurchaseRequestController::class, 'create'])
            ->name('purchase-requests.create');

        Route::post('/purchase-requests', [PurchaseRequestController::class, 'store'])
            ->name('purchase-requests.store');

        Route::get('/purchase-requests/{purchase_request}/edit', [PurchaseRequestController::class, 'edit'])
            ->name('purchase-requests.edit');

        Route::match(['put', 'patch'], '/purchase-requests/{purchase_request}', [PurchaseRequestController::class, 'update'])
            ->name('purchase-requests.update');

        Route::delete('/purchase-requests/{purchase_request}', [PurchaseRequestController::class, 'destroy'])
            ->name('purchase-requests.destroy');

        Route::post('/purchase-requests/{id}/approve',[PurchaseRequestController::class, 'approve'])
            ->name('purchase-requests.approve');
    });


    // ======================================
    // PURCHASE ORDER
    // Purchasing: kelola
    // Admin, Warehouse, Manager: lihat
    // ======================================

    Route::middleware('role:admin,purchasing,warehouse,manager')->group(function () {

        Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])
            ->name('purchase-orders.index');

    });

    Route::middleware('role:purchasing')->group(function () {

        Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])
            ->name('purchase-orders.create');

        Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])
            ->name('purchase-orders.store');

        Route::get('/purchase-orders/{purchase_order}/edit', [PurchaseOrderController::class, 'edit'])
            ->name('purchase-orders.edit');

        Route::match(['put', 'patch'], '/purchase-orders/{purchase_order}', [PurchaseOrderController::class, 'update'])
            ->name('purchase-orders.update');

        Route::delete('/purchase-orders/{purchase_order}', [PurchaseOrderController::class, 'destroy'])
            ->name('purchase-orders.destroy');

    });


    // ======================================
    // SALES ORDER
    // Sales: kelola
    // Admin, Warehouse, Manager: lihat
    // ======================================

    Route::middleware('role:admin,sales,warehouse,manager')->group(function () {

        Route::get('/sales-orders', [SalesOrderController::class, 'index'])
            ->name('sales-orders.index');

    });

    Route::middleware('role:sales')->group(function () {

        Route::get('/sales-orders/create', [SalesOrderController::class, 'create'])
            ->name('sales-orders.create');

        Route::post('/sales-orders', [SalesOrderController::class, 'store'])
            ->name('sales-orders.store');

        Route::post('/sales-orders/{id}/confirm', [SalesOrderController::class, 'confirm'])
            ->name('sales-orders.confirm');

        Route::get('/sales-orders/{sales_order}/edit', [SalesOrderController::class, 'edit'])
            ->name('sales-orders.edit');

        Route::match(['put', 'patch'], '/sales-orders/{sales_order}', [SalesOrderController::class, 'update'])
            ->name('sales-orders.update');

        Route::delete('/sales-orders/{sales_order}', [SalesOrderController::class, 'destroy'])
            ->name('sales-orders.destroy');
    });


    // ======================================
    // GOODS RECEIPT
    // Warehouse: kelola
    // Admin, Purchasing, Manager: lihat
    // ======================================

    Route::middleware('role:admin,purchasing,warehouse,manager')->group(function () {

        Route::get('/goods-receipts', [GoodsReceiptController::class, 'index'])
            ->name('goods-receipts.index');

    });

    Route::middleware('role:warehouse')->group(function () {

        Route::get('/goods-receipts/create', [GoodsReceiptController::class, 'create'])
            ->name('goods-receipts.create');

        Route::post('/goods-receipts', [GoodsReceiptController::class, 'store'])
            ->name('goods-receipts.store');

        Route::get('/goods-receipts/{goods_receipt}/edit', [GoodsReceiptController::class, 'edit'])
            ->name('goods-receipts.edit');

        Route::match(['put', 'patch'], '/goods-receipts/{goods_receipt}', [GoodsReceiptController::class, 'update'])
            ->name('goods-receipts.update');

        Route::delete('/goods-receipts/{goods_receipt}', [GoodsReceiptController::class, 'destroy'])
            ->name('goods-receipts.destroy');

    });


    // ======================================
    // GOODS ISSUE
    // Warehouse: kelola
    // Admin dan Manager: lihat
    // ======================================

    Route::middleware('role:admin,warehouse,manager')->group(function () {

        Route::get('/goods-issues', [GoodsIssueController::class, 'index'])
            ->name('goods-issues.index');

    });

    Route::middleware('role:warehouse')->group(function () {

        Route::get('/goods-issues/create', [GoodsIssueController::class, 'create'])
            ->name('goods-issues.create');

        Route::post('/goods-issues', [GoodsIssueController::class, 'store'])
            ->name('goods-issues.store');

    });



// ==========================================
// INVOICE
// Sales: kelola
// Admin dan Manager: lihat
// ==========================================

Route::middleware('role:admin,sales,manager')->group(function () {

    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->name('invoices.index');

    // ID invoice harus berupa angka
    Route::get('/invoices/{id}', [InvoiceController::class, 'show'])
        ->whereNumber('id')
        ->name('invoices.show');

});

Route::middleware('role:sales')->group(function () {

    Route::get('/invoices/create', [InvoiceController::class, 'create'])
        ->name('invoices.create');

    Route::post('/invoices', [InvoiceController::class, 'store'])
        ->name('invoices.store');

    Route::patch('/invoices/{id}/payment', [InvoiceController::class, 'markAsPaid'])
        ->name('invoices.payment');

});


});
