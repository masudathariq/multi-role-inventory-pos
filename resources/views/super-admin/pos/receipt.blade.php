
@php

    use App\Models\Setting;

    $setting = Setting::first();

@endphp

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>
        Receipt {{ $sale->invoice_number }}
    </title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: monospace;

            background: #e5e7eb;

            padding: 20px;
        }

        .receipt {

            width: 300px;

            margin: auto;

            background: white;

            padding: 15px;

            color: #111827;
        }

        .center {

            text-align: center;
        }

        .divider {

            border-top: 1px dashed #000;

            margin: 10px 0;
        }

        .row {

            display: flex;

            justify-content: space-between;

            font-size: 12px;

            margin-bottom: 4px;
        }

        .item {

            margin-bottom: 10px;
        }

        .item-name {

            font-size: 12px;

            font-weight: bold;
        }

        .item-detail {

            font-size: 11px;

            color: #555;
        }

        .total {

            font-size: 14px;

            font-weight: bold;
        }

        .small {

            font-size: 11px;
        }

        .barcode {

            margin-top: 15px;

            text-align: center;

            font-size: 24px;

            letter-spacing: 4px;
        }

        .no-print {

            text-align: center;

            margin-bottom: 15px;
        }

        .btn {

            padding: 10px 18px;

            border: none;

            cursor: pointer;

            border-radius: 6px;

            margin: 0 4px;
        }

        .btn-print {

            background: #4f46e5;

            color: white;
        }

        .btn-back {

            background: #d1d5db;

            color: black;

            text-decoration: none;
        }

        @media print {

            body {

                background: white;

                padding: 0;
            }

            .receipt {

                width: 100%;

                box-shadow: none;
            }

            .no-print {

                display: none;
            }
        }

    </style>

</head>

<body>

    {{-- ACTION --}}
    <div class="no-print">

        <button onclick="window.print()"
                class="btn btn-print">

            Print Struk

        </button>

        <a href="{{ route('super-admin.pos.index') }}"
           class="btn btn-back">

            Back POS

        </a>

    </div>

    {{-- RECEIPT --}}
    <div class="receipt">

        {{-- STORE --}}
        <div class="center">

            @if(!empty($setting?->store_logo))

                <img src="{{ asset('storage/' . $setting->store_logo) }}"
                     style="height:60px; margin:auto; margin-bottom:10px;">

            @endif

            <h2 style="font-size:18px; font-weight:bold; text-transform:uppercase;">

                {{ $setting->store_name ?? 'MY POS STORE' }}

            </h2>

            @if(!empty($setting?->store_address))

                <div class="small" style="margin-top:5px;">

                    {{ $setting->store_address }}

                </div>

            @endif

            @if(!empty($setting?->store_phone))

                <div class="small">

                    {{ $setting->store_phone }}

                </div>

            @endif

        </div>

        <div class="divider"></div>

        {{-- INFO --}}
        <div class="small">

            <div class="row">

                <span>Invoice</span>

                <span>{{ $sale->invoice_number }}</span>

            </div>

            <div class="row">

                <span>Date</span>

                <span>{{ $sale->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span>

            </div>

            <div class="row">

                <span>Cashier</span>

                <span>{{ $sale->user->name }}</span>

            </div>

        </div>

        <div class="divider"></div>

        {{-- ITEMS --}}
        @foreach($sale->details as $detail)

            <div class="item">

                <div class="item-name">

                    {{ $detail->product->product_name }}

                </div>

                <div class="row item-detail">

                    <span>

                        {{ $detail->quantity }}
                        x
                        {{ number_format($detail->price) }}

                    </span>

                    <span>

                        {{ number_format($detail->subtotal) }}

                    </span>

                </div>

            </div>

        @endforeach

        <div class="divider"></div>

        {{-- TOTAL --}}
        <div class="small">

            @php
                $subtotalItems = $sale->details->sum('subtotal');
                $taxAmount = $sale->total_amount - $subtotalItems;
            @endphp

            <div class="row">

                <span>Subtotal</span>

                <span>

                    Rp {{ number_format($subtotalItems) }}

                </span>

            </div>

            <div class="row">

                <span>Pajak</span>

                <span>

                    Rp {{ number_format($taxAmount) }}

                </span>

            </div>

            <div class="row">

                <span>Total</span>

                <span>

                    Rp {{ number_format($sale->total_amount) }}

                </span>

            </div>

            <div class="row">

                <span>Bayar</span>

                <span>

                    Rp {{ number_format($sale->payment_amount) }}

                </span>

            </div>

            <div class="row total">

                <span>Kembali</span>

                <span>

                    Rp {{ number_format($sale->change_amount) }}

                </span>

            </div>

        </div>

        <div class="divider"></div>

        {{-- FOOTER --}}
        <div class="center small">

            <div style="margin-bottom:5px;">

                THANK YOU

            </div>

            <div>

                PLEASE COME AGAIN

            </div>

        </div>

        <div class="center small">

            {{ $sale->invoice_number }}

        </div>

    </div>

    {{-- AUTO PRINT --}}
    <script>

        window.onload = function() {

            window.print();

        };

    </script>

</body>

</html>
