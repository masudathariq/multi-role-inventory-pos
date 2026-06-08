<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Setting;
use App\Models\StockHistory;

use App\Helpers\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    /**
     * POS Dashboard
     */
    public function index()
    {
        $products = Product::where('status', 'active')
            ->orderBy('product_name')
            ->get();

        $setting = Setting::first();

        return view('super-admin.pos.index', compact(
            'products',
            'setting'
        ));
    }


    /**
     * Scan barcode product
     */
    public function scan(Request $request)
    {
        $request->validate([
            'barcode' => 'required'
        ]);

        $barcode = trim($request->barcode);

        $product = Product::where('barcode', $barcode)
            ->where('status', 'active')
            ->first();

        if (!$product) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }

        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }


/**
 * LIVE SEARCH PRODUCT
 */
public function search(Request $request)
{
    $keyword = trim($request->keyword);

    $products = Product::where('status', 'active')
        ->where(function ($query) use ($keyword) {

            $query->where('product_name', 'like', "%{$keyword}%")
                  ->orWhere('barcode', 'like', "%{$keyword}%");

        })
        ->take(10)
        ->get();

    return response()->json($products);
}


    /**
     * Checkout POS
     */

    public function checkout(Request $request)
    {
        try {

            $request->validate([
                'product_id' => 'required|array',
                'product_id.*' => 'required|exists:products,id',

                'quantity' => 'required|array',
                'quantity.*' => 'required|integer|min:1',

                'payment_amount' => 'required|integer|min:1',
            ]);

            $sale = DB::transaction(function () use ($request) {

                $setting = Setting::first();
                $taxPercentage = $setting->tax_percentage ?? 0;

                /**
                 * TOTAL
                 */
                $subtotal = 0;

                foreach ($request->product_id as $key => $productId) {

                    $product = Product::findOrFail($productId);

                    $qty = $request->quantity[$key];

                    /**
                     * SKIP QTY 0
                     */
                    if ($qty <= 0) {
                        continue;
                    }

                    $subtotal += ($product->sell_price * $qty);
                }

                $taxAmount = ($subtotal * $taxPercentage) / 100;
                $grandTotal = $subtotal + $taxAmount;

                /**
                 * VALIDATION EMPTY CART
                 */
                if ($subtotal <= 0) {

                    throw new \Exception('Cart is empty.');
                }

                /**
                 * PAYMENT VALIDATION
                 */
                if ($request->payment_amount < $grandTotal) {

                    throw new \Exception('Payment is not enough.');
                }

                /**
                 * CREATE SALE
                 */
                $sale = Sale::create([

                    'user_id' => Auth::id(),

                    'invoice_number' => 'SALE-' . time(),

                    'total_amount' => $grandTotal,

                    'payment_amount' => $request->payment_amount,

                    'change_amount' => $request->payment_amount - $grandTotal,

                    'sale_date' => now()->format('Y-m-d'),
                ]);

                /**
                 * LOOP PRODUCT
                 */
                foreach ($request->product_id as $key => $productId) {

                    $product = Product::findOrFail($productId);

                    $qty = $request->quantity[$key];

                    /**
                     * SKIP QTY 0
                     */
                    if ($qty <= 0) {
                        continue;
                    }

                    /**
                     * STOCK VALIDATION
                     */
                    if ($qty > $product->stock) {

                        throw new \Exception(
                            $product->product_name . ' stock is not enough.'
                        );
                    }

                    $subtotal = $product->sell_price * $qty;

                    /**
                     * CREATE SALE DETAIL
                     */
                    SaleDetail::create([

                        'sale_id' => $sale->id,

                        'product_id' => $product->id,

                        'quantity' => $qty,

                        'price' => $product->sell_price,

                        'subtotal' => $subtotal,
                    ]);

                    /**
                     * STOCK BEFORE
                     */
                    $stockBefore = $product->stock;

                    /**
                     * REDUCE STOCK
                     */
                    $product->stock -= $qty;

                    $product->save();

                    /**
                     * STOCK HISTORY
                     */
                    StockHistory::create([

                        'product_id' => $product->id,

                        'user_id' => Auth::id(),

                        'type' => 'OUT',

                        'quantity' => $qty,

                        'stock_before' => $stockBefore,

                        'stock_after' => $product->stock,

                        'note' => 'POS Invoice : ' . $sale->invoice_number,
                    ]);
                }

                return $sale;
            });

            Activity::log(
                'POS',
                'Create',
                "Completed sale {$sale->invoice_number}. Total: Rp " . number_format($sale->total_amount, 0, ',', '.') . ", paid: Rp " . number_format($sale->payment_amount, 0, ',', '.') . ", change: Rp " . number_format($sale->change_amount, 0, ',', '.') . "."
            );

            $receiptRoute = Auth::user()->role === 'kasir'
                ? 'kasir.pos.receipt'
                : 'super-admin.pos.receipt';

            return redirect()
                ->route($receiptRoute, $sale->id);
        } catch (\Exception $e) {

            return back()->withErrors([
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Receipt transaction
     */
    public function receipt(Sale $sale)
    {
        $setting = Setting::first();

        $sale->load([
            'details.product',
            'user'
        ]);

        return view('super-admin.pos.receipt', compact(
            'sale',
            'setting'
        ));
    }

    /**
     * Kasir transaction history
     */
    public function history(Request $request)
    {
        $query = Sale::with('details.product')
            ->where('user_id', Auth::id());

        if ($request->search) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        if ($request->from_date) {
            $query->whereDate('sale_date', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('sale_date', '<=', $request->to_date);
        }

        $sales = $query->latest()->paginate(10)->withQueryString();

        $summaryQuery = Sale::where('user_id', Auth::id());
        if ($request->search) {
            $summaryQuery->where('invoice_number', 'like', '%' . $request->search . '%');
        }
        if ($request->from_date) {
            $summaryQuery->whereDate('sale_date', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $summaryQuery->whereDate('sale_date', '<=', $request->to_date);
        }

        $totalRevenue = $summaryQuery->sum('total_amount');
        $totalTransactions = $summaryQuery->count();
        $averageTicket = $totalTransactions ? ($totalRevenue / $totalTransactions) : 0;

        return view('kasir.pos.history', compact(
            'sales',
            'totalRevenue',
            'totalTransactions',
            'averageTicket'
        ));
    }
}
