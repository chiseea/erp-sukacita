
@extends('layouts.app')

@section('title', 'Tambah Goods Receipt - Sukacita ERP')
@section('page-heading', 'Tambah Goods Receipt')

@section('content')

<style>
    .gr-form {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .gr-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
    }

    .gr-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .gr-card-header h3 {
        margin: 0;
        font-size: 18px;
        color: #1e293b;
    }

    .gr-description {
        color: #64748b;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .gr-form .form-group {
        margin-bottom: 0;
        min-width: 0;
    }

    .gr-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .gr-form input,
    .gr-form select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #334155;
        font-size: 14px;
        box-sizing: border-box;
    }

    .gr-form input:focus,
    .gr-form select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .gr-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .gr-product-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .gr-product-row {
        display: grid;
        grid-template-columns: minmax(190px, 1.5fr) minmax(130px, 0.8fr)
            minmax(150px, 1fr) minmax(160px, 1fr) auto;
        align-items: start;
        gap: 14px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .gr-product-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 7px;
        margin-top: 10px;
    }

    .gr-summary-item {
        padding: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        min-width: 0;
    }

    .gr-summary-item small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .gr-summary-item strong {
        color: #1e293b;
        font-size: 13px;
    }

.gr-product-row .gr-remove-btn {
    align-self: start;
    margin-top: 23px;
}

    .gr-remove-btn {
        min-height: 43px;
        padding: 0 15px;
        border: none;
        border-radius: 7px;
        background: #fee2e2;
        color: #b91c1c;
        font-weight: 600;
        cursor: pointer;
    }

    .gr-remove-btn:hover {
        background: #fecaca;
    }

    .gr-help {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-top: 7px;
    }

    .gr-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .gr-form-footer .btn {
        min-height: 42px;
        padding: 10px 18px;
    }

    .gr-error-list {
        margin: 10px 0 0;
        padding-left: 20px;
    }

    .gr-empty-state {
        padding: 22px;
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #9a3412;
        border-radius: 9px;
        font-size: 14px;
    }

    .gr-empty-state strong {
        display: block;
        margin-bottom: 5px;
    }

    @media (max-width: 1100px) {
        .gr-product-row {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 650px) {
        .gr-card {
            padding: 17px;
        }

        .gr-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .gr-info-grid,
        .gr-product-row {
            grid-template-columns: 1fr;
        }

        .gr-product-summary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .gr-form-footer {
            flex-direction: column;
        }

        .gr-form-footer .btn {
            width: 100%;
            text-align: center;
        }

        .gr-remove-btn {
            width: 100%;
        }
    }
</style>

<div class="content">

    {{-- HEADER --}}
    <div class="content-header">
        <div>
            <h3>Form Penerimaan Barang</h3>
            <p style="color: #64748b; margin-top: 7px;">
                Catat penerimaan barang berdasarkan Purchase Order yang telah disetujui.
            </p>
        </div>

        <a href="{{ route('goods-receipts.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="gr-error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($purchaseOrders->isEmpty())

        <div class="gr-empty-state">
            <strong>Purchase Order Belum Tersedia</strong>
            Belum ada Purchase Order yang masih memiliki barang
            belum diterima untuk dicatat melalui Goods Receipt.
        </div>

    @else

        @php
            $oldProducts = old('products', [
                [
                    'product_id' => '',
                    'received_quantity' => '',
                    'batch_number' => '',
                    'expiration_date' => '',
                ]
            ]);
        @endphp

        <form action="{{ route('goods-receipts.store') }}"
              method="POST"
              class="gr-form">

            @csrf

            {{-- INFORMASI PENERIMAAN --}}
            <div class="gr-card">

                <div class="gr-card-header">
                    <div>
                        <h3>Informasi Penerimaan</h3>
                        <p class="gr-description">
                            Tentukan tanggal penerimaan dan Purchase Order
                            sebagai sumber barang.
                        </p>
                    </div>
                </div>

                <div class="gr-info-grid">

                    <div class="form-group">
                        <label for="receipt_date">
                            Tanggal Penerimaan
                        </label>

                        <input
                            type="date"
                            id="receipt_date"
                            name="receipt_date"
                            value="{{ old('receipt_date', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="po_id">Purchase Order</label>

                        <select name="po_id" id="po_id" required>
                            <option value="">-- Pilih Purchase Order --</option>

                            @foreach ($purchaseOrders as $po)
                                <option
                                    value="{{ $po->po_id }}"
                                    @selected(old('po_id') == $po->po_id)
                                >
                                    PO-{{ $po->po_id }} -
                                    {{ $po->supplier->supplier_name ?? '-' }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

            </div>

            {{-- DETAIL BARANG --}}
            <div class="gr-card">

                <div class="gr-card-header">
                    <div>
                        <h3>Detail Barang Diterima</h3>
                        <p class="gr-description">
                            Pilih produk dari PO, masukkan jumlah diterima,
                            nomor batch, dan tanggal kedaluwarsa.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="add-product"
                        class="btn btn-primary"
                    >
                        + Tambah Produk
                    </button>
                </div>

                <div id="product-container" class="gr-product-list">

                    @foreach ($oldProducts as $index => $item)

                        <div class="gr-product-row product-row">

                            <div class="form-group">
                                <label>Produk</label>

                                <select
                                    name="products[{{ $index }}][product_id]"
                                    class="product-select"
                                    required
                                >
                                    <option value="">
                                        -- Pilih Produk --
                                    </option>
                                </select>

                                <div class="gr-product-summary">
                                    <div class="gr-summary-item">
                                        <small>Jumlah Pesanan</small>
                                        <strong class="ordered-quantity">-</strong>
                                    </div>
                                    <div class="gr-summary-item">
                                        <small>Sudah Diterima</small>
                                        <strong class="previous-quantity">-</strong>
                                    </div>
                                    <div class="gr-summary-item">
                                        <small>Sisa Pesanan</small>
                                        <strong class="remaining-quantity">-</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Jumlah Diterima Sekarang</label>

                                <input
                                    type="number"
                                    name="products[{{ $index }}][received_quantity]"
                                    class="received-quantity-input"
                                    min="1"
                                    value="{{ $item['received_quantity'] ?? '' }}"
                                    required
                                >
                                <small class="gr-help">Isi sesuai jumlah aktual yang diterima.</small>
                            </div>

                            <div class="form-group">
                                <label>Nomor Batch/Lot</label>

                                <input
                                    type="text"
                                    name="products[{{ $index }}][batch_number]"
                                    maxlength="100"
                                    value="{{ $item['batch_number'] ?? '' }}"
                                    placeholder="Contoh: EO-001"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label>Tanggal Kedaluwarsa</label>

                                <input
                                    type="date"
                                    name="products[{{ $index }}][expiration_date]"
                                    class="expiration-input"
                                    value="{{ $item['expiration_date'] ?? '' }}"
                                >

                                <small class="gr-help">
                                    Wajib diisi untuk produk FEFO.
                                </small>
                            </div>

                            <button
                                type="button"
                                class="gr-remove-btn remove-product"
                            >
                                Hapus
                            </button>

                        </div>

                    @endforeach

                </div>

                <p class="gr-description" style="margin-top: 16px;">
                    Pastikan jumlah penerimaan tidak melebihi sisa pesanan
                    pada Purchase Order.
                </p>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="gr-card">

                <div class="gr-form-footer">

                    <a href="{{ route('goods-receipts.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Goods Receipt
                    </button>

                </div>

            </div>

        </form>

    @endif

</div>

@if (!$purchaseOrders->isEmpty())

<script>
    const poSelect = document.getElementById('po_id');
    const container = document.getElementById('product-container');
    const addProductButton = document.getElementById('add-product');

    let productIndex = {{ count($oldProducts) }};

    // Data produk dan ringkasan penerimaan sudah disiapkan oleh controller.
    const productsByPo = @json($productsByPo);

    function updateProductSummary(row) {
        const select = row.querySelector('.product-select');
        const selectedOption = select.selectedOptions[0];
        const product = selectedOption?.dataset.product
            ? JSON.parse(selectedOption.dataset.product)
            : null;
        const quantityInput = row.querySelector('.received-quantity-input');

        row.querySelector('.ordered-quantity').textContent =
            product ? product.ordered_quantity : '-';
        row.querySelector('.previous-quantity').textContent =
            product ? product.previous_quantity : '-';
        row.querySelector('.remaining-quantity').textContent =
            product ? product.remaining_quantity : '-';

        if (product) {
            quantityInput.max = product.remaining_quantity;
            quantityInput.disabled = false;
        } else {
            quantityInput.removeAttribute('max');
            quantityInput.value = '';
            quantityInput.disabled = true;
        }
    }

    // Memperbarui pilihan produk berdasarkan PO yang dipilih.
    function updateProductOptions() {
        const selectedPO = poSelect.value;
        const products = productsByPo[selectedPO] || [];

        container.querySelectorAll('.product-row').forEach(row => {
            const select = row.querySelector('.product-select');
            const previousValue = select.value;

            select.innerHTML = '';
            select.add(new Option('-- Pilih Produk --', ''));

            products.forEach(product => {
                const option = new Option(
                    product.product_name,
                    product.product_id
                );

                option.dataset.method = product.method;
                option.dataset.product = JSON.stringify(product);
                select.add(option);
            });

            if (products.some(product => String(product.product_id) === previousValue)) {
                select.value = previousValue;
            }

            updateProductSummary(row);
            updateExpirationRequirement(row);
        });
    }

    // Mengatur kewajiban tanggal kedaluwarsa untuk FEFO
    function updateExpirationRequirement(row) {

        const productSelect = row.querySelector('.product-select');
        const expirationInput = row.querySelector('.expiration-input');

        const selectedOption = productSelect.selectedOptions[0];
        const method = selectedOption?.dataset.method || '';

        expirationInput.required = method === 'FEFO';
    }

    // Ketika Purchase Order berubah
    poSelect.addEventListener('change', function () {
        updateProductOptions();
    });

    // Ketika produk dipilih
    container.addEventListener('change', function (event) {

        if (event.target.classList.contains('product-select')) {
            const row = event.target.closest('.product-row');
            updateProductSummary(row);
            updateExpirationRequirement(row);
        }
    });

    // Menambahkan baris produk
    addProductButton.addEventListener('click', function () {

        if (!poSelect.value) {
            alert('Pilih Purchase Order terlebih dahulu.');
            return;
        }

        const firstRow = container.querySelector('.product-row');
        const row = firstRow.cloneNode(true);

        // Kosongkan input
        row.querySelectorAll('input').forEach(input => {
            input.value = '';
        });

        // Kosongkan dropdown
        row.querySelectorAll('select').forEach(select => {
            select.value = '';
        });

        row.querySelector('.expiration-input').required = false;
        row.querySelector('.received-quantity-input').disabled = true;
        row.querySelector('.received-quantity-input').removeAttribute('max');
        row.querySelector('.ordered-quantity').textContent = '-';
        row.querySelector('.previous-quantity').textContent = '-';
        row.querySelector('.remaining-quantity').textContent = '-';

        // Perbarui indeks input
        row.querySelectorAll('[name]').forEach(input => {

            input.name = input.name.replace(
                /\[\d+\]/,
                `[${productIndex}]`
            );

        });

        container.appendChild(row);

        productIndex++;

        updateProductOptions();
    });

    // Menghapus baris produk
    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-product');

        if (!removeButton) {
            return;
        }

        const rows = container.querySelectorAll('.product-row');

        if (rows.length > 1) {
            removeButton.closest('.product-row').remove();
        } else {
            alert('Minimal harus ada satu produk.');
        }
    });

    // Memuat pilihan produk saat halaman dibuka
    updateProductOptions();

    // Mengembalikan pilihan produk setelah validasi gagal
    const oldProducts = @json(old('products', []));

    if (Array.isArray(oldProducts)) {

        oldProducts.forEach((oldProduct, index) => {

            const rows = container.querySelectorAll('.product-row');
            const row = rows[index];

            if (!row) {
                return;
            }

            if (oldProduct.product_id) {
                row.querySelector('.product-select').value =
                    oldProduct.product_id;
            }

            updateProductSummary(row);
            updateExpirationRequirement(row);
        });
    }

    // Pastikan field jumlah hanya aktif setelah produk dipilih.
    container.querySelectorAll('.product-row').forEach(row => {
        updateProductSummary(row);
    });
</script>

@endif

@endsection
