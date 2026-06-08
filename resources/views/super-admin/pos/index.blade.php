@extends('layouts.app')

@section('content')

    @php
        $posRoutePrefix = auth()->user()->role === 'kasir' ? 'kasir' : 'super-admin';
    @endphp

    <div class="p-4 md:p-6 space-y-6 max-w-full overflow-x-hidden bg-gradient-to-br from-emerald-50/30 to-white">

        {{-- HEADER SECTION --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <div class="h-7 w-1 rounded-full bg-emerald-500"></div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Kasir POS</p>
                </div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900">Point of Sale</h1>
                <p class="mt-1 text-sm text-gray-500">Scan barcode dan proses transaksi penjualan</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="text-xs text-gray-400 bg-white px-3 py-1.5 rounded-full shadow-sm border border-gray-100">
                    {{ now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y H:i') }}
                </div>
            </div>
        </div>

        {{-- SUCCESS ALERT --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR ALERT --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- KIRI (2/3) --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- SCANNER CARD --}}
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 bg-gray-50/30 px-4 py-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Scanner Barcode</p>
                            <p class="mt-0.5 text-xs text-gray-500">Mendukung scanner hardware & kamera</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" id="start-camera"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Buka Kamera
                            </button>
                            <button type="button" id="stop-camera"
                                class="hidden inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Tutup Kamera
                            </button>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                            </svg>
                            <input type="text" id="barcode-input" placeholder="Scan barcode atau ketik nama produk…"
                                autofocus
                                class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                        </div>
                        <div id="search-results"
                            class="hidden mt-2 overflow-hidden rounded-lg border border-gray-100 bg-white shadow-sm"></div>
                        <div id="reader-wrapper" class="hidden mt-4">
                            <div id="reader" class="overflow-hidden rounded-xl border border-gray-100"></div>
                        </div>
                    </div>
                </div>

                {{-- KERANJANG CARD --}}
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50/30 px-4 py-3">
                        <p class="text-sm font-semibold text-gray-900">Keranjang Belanja</p>
                        <span id="cart-count"
                            class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">0
                            item</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto text-sm">
                            <thead>
                                <tr
                                    class="border-b border-gray-100 bg-gray-50/50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    <th class="px-4 py-3">Produk</th>
                                    <th class="px-4 py-3">Harga</th>
                                    <th class="px-4 py-3">Qty</th>
                                    <th class="px-4 py-3">Subtotal</th>
                                    <th class="px-4 py-3 text-center">Hapus</th>
                                </tr>
                            </thead>
                            <tbody id="cart-body" class="divide-y divide-gray-50">
                                <tr id="empty-cart">
                                    <td colspan="5" class="px-4 py-14 text-center text-sm text-gray-400">
                                        Keranjang masih kosong
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- KANAN (1/3) --}}
            <div>
                <form action="{{ route($posRoutePrefix . '.pos.checkout') }}" method="POST">
                    @csrf
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                        <div class="border-b border-gray-100 bg-gray-50/30 px-4 py-3">
                            <p class="text-sm font-semibold text-gray-900">Ringkasan Pembayaran</p>
                        </div>
                        <div class="p-5 space-y-5">
                            {{-- RINGKASAN --}}
                            <div class="rounded-xl bg-gray-50/80 p-4 border border-gray-100">
                                <div class="flex justify-between text-xs text-gray-500 mb-2">
                                    <span>Subtotal</span>
                                    <span id="subtotal-display" class="font-medium text-gray-700">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500 mb-2">
                                    <span>Pajak ({{ $setting->tax_percentage ?? 0 }}%)</span>
                                    <span id="tax-display" class="font-medium text-gray-700">Rp 0</span>
                                </div>
                                <div class="mt-3 pt-2 border-t border-gray-200">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Akhir</p>
                                    <p id="grand-total" class="mt-1 text-2xl font-bold text-emerald-700">Rp 0</p>
                                </div>
                            </div>

                            {{-- BAYAR --}}
                            <div>
                                <label
                                    class="mb-1.5 block text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah
                                    Dibayar</label>
                                <input type="number" name="payment_amount" id="payment-amount" placeholder="0"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-base text-gray-900 placeholder-gray-400 focus:border-emerald-300 focus:outline-none focus:ring-1 focus:ring-emerald-300 transition">
                            </div>

                            {{-- KEMBALIAN --}}
                            <div class="rounded-xl bg-emerald-50/50 border border-emerald-100 px-4 py-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Kembalian</p>
                                <p id="change-amount" class="mt-1 text-2xl font-bold text-emerald-700">Rp 0</p>
                            </div>

                            {{-- HIDDEN INPUTS --}}
                            <div id="hidden-inputs"></div>

                            {{-- TOMBOL PROSES --}}
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Proses Transaksi
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    {{-- HTML5 QR CODE (script tetap sama) --}}
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        let cart = [];
        let html5QrCode = null;
        let lastScanned = '';
        const taxPercentage = {{ $setting->tax_percentage ?? 0 }};

        const barcodeInput = document.getElementById('barcode-input');
        const searchResults = document.getElementById('search-results');
        const startCameraBtn = document.getElementById('start-camera');
        const stopCameraBtn = document.getElementById('stop-camera');
        const readerWrapper = document.getElementById('reader-wrapper');

        // ENTER
        barcodeInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                scanBarcode();
            }
        });

        // LIVE SEARCH
        barcodeInput.addEventListener('input', function() {
            const keyword = this.value.trim();
            if (keyword.length < 1) {
                searchResults.classList.add('hidden');
                searchResults.innerHTML = '';
                return;
            }
            fetch("{{ route($posRoutePrefix . '.pos.search') }}?keyword=" + keyword)
                .then(r => r.json())
                .then(products => {
                    searchResults.innerHTML = '';
                    if (products.length === 0) {
                        searchResults.classList.remove('hidden');
                        searchResults.innerHTML =
                            `<div class="px-4 py-3 text-sm text-gray-400">Produk tidak ditemukan</div>`;
                        return;
                    }
                    searchResults.classList.remove('hidden');
                    products.forEach(product => {
                        searchResults.innerHTML += `
                            <button type="button" onclick='selectProduct(${JSON.stringify(product)})'
                                class="w-full border-b border-gray-100 px-4 py-3 text-left last:border-0 hover:bg-emerald-50/30 transition">
                                <div class="text-sm font-medium text-gray-900">${product.product_name}</div>
                                <div class="mt-0.5 text-xs text-gray-400">Barcode: ${product.barcode} · Rp ${parseInt(product.sell_price).toLocaleString('id')}</div>
                            </button>`;
                    });
                });
        });

        // SCAN BARCODE
        function scanBarcode() {
            const barcode = barcodeInput.value.trim();
            if (!barcode) return;
            fetch("{{ route($posRoutePrefix . '.pos.scan') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        barcode
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.success) {
                        alert(data.message);
                        barcodeInput.value = '';
                        return;
                    }
                    addToCart(data.product);
                    barcodeInput.value = '';
                })
                .catch(() => alert('Gagal memindai barcode'));
        }

        // ADD TO CART
        function addToCart(product) {
            const existing = cart.find(item => item.id == product.id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.product_name,
                    price: product.sell_price,
                    qty: 1
                });
            }
            renderCart();
            playBeep();
        }

        // RENDER CART
        function renderCart() {
            const cartBody = document.getElementById('cart-body');
            const hiddenInputs = document.getElementById('hidden-inputs');
            const cartCount = document.getElementById('cart-count');
            cartBody.innerHTML = '';
            hiddenInputs.innerHTML = '';

            if (cart.length === 0) {
                cartBody.innerHTML =
                    `<tr><td colspan="5" class="px-4 py-14 text-center text-sm text-gray-400">Keranjang masih kosong</td></tr>`;
                document.getElementById('subtotal-display').innerText = 'Rp 0';
                document.getElementById('tax-display').innerText = 'Rp 0';
                document.getElementById('grand-total').innerText = 'Rp 0';
                document.getElementById('change-amount').innerText = 'Rp 0';
                cartCount.innerText = '0 item';
                return;
            }

            let subtotalCart = 0;
            let totalItems = 0;
            let grandTotal = 0;

            cart.forEach((item, index) => {
                const subtotal = item.price * item.qty;
                subtotalCart += subtotal;
                cartBody.innerHTML += `
                    <tr class="border-b border-gray-100 hover:bg-emerald-50/30 transition-colors">
                        <td class="px-4 py-3 text-sm font-medium text-gray-800">${item.name}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">Rp ${parseInt(item.price).toLocaleString('id')}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="decreaseQty(${index})"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 transition text-base font-medium">−</button>
                                <span class="min-w-[24px] text-center text-sm font-medium text-gray-900">${item.qty}</span>
                                <button type="button" onclick="increaseQty(${index})"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 transition text-base font-medium">+</button>
                            </div>
                         </td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">Rp ${subtotal.toLocaleString('id')}</td>
                        <td class="px-4 py-3 text-center">
                            <button type="button" onclick="removeItem(${index})"
                                class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-100 transition">Hapus</button>
                        </td>
                    </tr>`;

                totalItems += item.qty;
                hiddenInputs.innerHTML += `
                    <input type="hidden" name="product_id[]" value="${item.id}">
                    <input type="hidden" name="quantity[]" value="${item.qty}">`;
            });

            const taxAmount = (subtotalCart * taxPercentage) / 100;
            grandTotal = subtotalCart + taxAmount;

            document.getElementById('subtotal-display').innerText = 'Rp ' + subtotalCart.toLocaleString('id');
            document.getElementById('tax-display').innerText = 'Rp ' + taxAmount.toLocaleString('id');
            document.getElementById('grand-total').innerText = 'Rp ' + grandTotal.toLocaleString('id');
            cartCount.innerText = totalItems + ' item';
            calculateChange(grandTotal);
        }

        function increaseQty(index) {
            cart[index].qty++;
            renderCart();
        }

        function decreaseQty(index) {
            if (cart[index].qty > 1) {
                cart[index].qty--;
            } else {
                cart.splice(index, 1);
            }
            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        document.getElementById('payment-amount').addEventListener('input', function() {
            let subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
            let tax = (subtotal * taxPercentage) / 100;
            let total = subtotal + tax;
            calculateChange(total);
        });

        function calculateChange(total) {
            const payment = parseInt(document.getElementById('payment-amount').value) || 0;
            const change = payment - total;
            const el = document.getElementById('change-amount');
            el.innerText = 'Rp ' + change.toLocaleString('id');
            el.className = change < 0 ?
                'mt-1 text-2xl font-bold text-red-600' :
                'mt-1 text-2xl font-bold text-emerald-700';
        }

        // KAMERA
        startCameraBtn.addEventListener('click', async function() {
            readerWrapper.classList.remove('hidden');
            startCameraBtn.classList.add('hidden');
            stopCameraBtn.classList.remove('hidden');
            html5QrCode = new Html5Qrcode("reader", {
                formatsToSupport: [
                    Html5QrcodeSupportedFormats.EAN_13, Html5QrcodeSupportedFormats.EAN_8,
                    Html5QrcodeSupportedFormats.CODE_128, Html5QrcodeSupportedFormats.CODE_39,
                    Html5QrcodeSupportedFormats.UPC_A, Html5QrcodeSupportedFormats.QR_CODE
                ],
                experimentalFeatures: {
                    useBarCodeDetectorIfSupported: true
                }
            });
            try {
                const cameras = await Html5Qrcode.getCameras();
                if (!cameras.length) {
                    alert('Kamera tidak ditemukan');
                    return;
                }
                const back = cameras.find(c => /back|rear|environment/i.test(c.label)) ?? cameras[0];
                await html5QrCode.start(back.id, {
                    fps: 15,
                    qrbox: (w, h) => ({
                        width: Math.floor(w * 0.9),
                        height: Math.min(180, Math.floor(h * 0.35))
                    }),
                    aspectRatio: 1.777778
                }, onScanSuccess);
            } catch {
                alert('Tidak dapat mengakses kamera');
            }
        });

        stopCameraBtn.addEventListener('click', async function() {
            if (html5QrCode) {
                await html5QrCode.stop();
                await html5QrCode.clear();
            }
            readerWrapper.classList.add('hidden');
            stopCameraBtn.classList.add('hidden');
            startCameraBtn.classList.remove('hidden');
        });

        function onScanSuccess(decodedText) {
            const barcode = decodedText.trim();
            if (barcode === lastScanned) return;
            lastScanned = barcode;
            barcodeInput.value = barcode;
            scanBarcode();
            setTimeout(() => {
                lastScanned = '';
            }, 1500);
        }

        function playBeep() {
            new Audio('https://actions.google.com/sounds/v1/cartoon/beep_short.ogg').play();
        }

        function selectProduct(product) {
            addToCart(product);
            barcodeInput.value = '';
            searchResults.innerHTML = '';
            searchResults.classList.add('hidden');
            barcodeInput.focus();
        }

        document.addEventListener('click', function(e) {
            if (!barcodeInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });
    </script>

@endsection
