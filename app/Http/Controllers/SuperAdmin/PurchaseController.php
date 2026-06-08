<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\StockHistory;
use App\Models\Supplier;

use App\Helpers\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display purchase list
     */
    public function index()
    {
        $purchases = Purchase::with([
            'supplier',
            'user'
        ])
        ->latest()
        ->paginate(10);

        return view('super-admin.purchases.index', compact(
            'purchases'
        ));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('supplier_name')->get();

        $products = Product::orderBy('product_name')->get();

        return view('super-admin.purchases.create', compact(
            'suppliers',
            'products'
        ));
    }

    /**
     * Store purchase
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',

            'product_id' => 'required|array',
            'product_id.*' => 'required|exists:products,id',

            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',

            'price' => 'required|array',
            'price.*' => 'required|integer|min:1',
        ]);

        $purchase = DB::transaction(function () use ($request) {

            /**
             * TOTAL
             */
            $totalAmount = 0;

            foreach ($request->product_id as $key => $productId) {

                $qty = $request->quantity[$key];

                $price = $request->price[$key];

                $totalAmount += ($qty * $price);
            }

            /**
             * CREATE PURCHASE
             */
            $purchase = Purchase::create([

                'supplier_id' => $request->supplier_id,

                'user_id' => Auth::id(),

                'invoice_number' => 'PUR-' . time(),

                'total_amount' => $totalAmount,

                'purchase_date' => $request->purchase_date,

                'note' => $request->note,
            ]);

            /**
             * LOOP PRODUCTS
             */
            foreach ($request->product_id as $key => $productId) {

                $product = Product::findOrFail($productId);

                $qty = $request->quantity[$key];

                $price = $request->price[$key];

                $subtotal = $qty * $price;

                /**
                 * CREATE DETAIL
                 */
                PurchaseDetail::create([

                    'purchase_id' => $purchase->id,

                    'product_id' => $productId,

                    'quantity' => $qty,

                    'price' => $price,

                    'subtotal' => $subtotal,
                ]);

                /**
                 * STOCK BEFORE
                 */
                $stockBefore = $product->stock;

                /**
                 * UPDATE STOCK
                 */
                $product->stock += $qty;

                $product->save();

                /**
                 * STOCK HISTORY
                 */
                StockHistory::create([

                    'product_id' => $product->id,

                    'user_id' => Auth::id(),

                    'type' => 'IN',

                    'quantity' => $qty,

                    'stock_before' => $stockBefore,

                    'stock_after' => $product->stock,

                    'note' => 'Purchase Invoice : ' . $purchase->invoice_number,
                ]);
            }

            return $purchase->load('supplier');
        });

        Activity::log(
            'Purchase',
            'Create',
            "Created purchase {$purchase->invoice_number} from {$purchase->supplier?->supplier_name}. Total: Rp " . number_format($purchase->total_amount, 0, ',', '.') . "."
        );

        return redirect()
            ->route('super-admin.purchases.index')
            ->with('success', 'Purchase created successfully');
    }

    /**
     * Show purchase detail
     */
    public function show(Purchase $purchase)
    {
        $purchase->load([
            'supplier',
            'user',
            'details.product'
        ]);

        return view('super-admin.purchases.show', compact(
            'purchase'
        ));
    }

    /**
     * Delete purchase
     */
    public function destroy(Purchase $purchase)
    {
        $invoiceNumber = $purchase->invoice_number;
        $totalAmount = $purchase->total_amount;

        $purchase->delete();

        Activity::log(
            'Purchase',
            'Delete',
            "Deleted purchase {$invoiceNumber}. Total: Rp " . number_format($totalAmount, 0, ',', '.') . "."
        );

        return redirect()
            ->route('super-admin.purchases.index')
            ->with('success', 'Purchase deleted successfully');
    }
}
