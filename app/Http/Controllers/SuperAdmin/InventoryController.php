<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Activity;
use App\Models\StockHistory;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Display inventory history
     */
    public function index(Request $request)
    {
        $query = StockHistory::with([
            'product',
            'user'
        ]);

        /**
         * SEARCH PRODUCT
         */
        if ($request->search) {

            $query->whereHas('product', function ($q) use ($request) {

                $q->where('product_name', 'like', '%' . $request->search . '%');
            });
        }

        /**
         * FILTER TYPE
         */
        if ($request->type) {

            $query->where('type', $request->type);
        }

        $inventories = $query->latest()->paginate(10);

        return view('super-admin.inventories.index', compact(
            'inventories'
        ));
    }

    /**
     * Show inventory form
     */
    public function create()
    {
        $products = Product::orderBy('product_name')->get();

        return view('super-admin.inventories.create', compact(
            'products'
        ));
    }

    /**
     * Store inventory movement
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:IN,OUT,ADJUSTMENT',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable',
        ]);

        return DB::transaction(function () use ($request) {
            // FIND PRODUCT
            $product = Product::findOrFail($request->product_id);

            // STOCK BEFORE
            $stockBefore = $product->stock;

            // STOCK CALCULATION
            if ($request->type == 'IN') {
                $product->stock += $request->quantity;
            } elseif ($request->type == 'OUT') {
                // VALIDATION STOCK
                if ($request->quantity > $product->stock) {
                    // Menggunakan redirect back di luar atau melempar exception di dalam transaksi
                    throw new \Exception('Stock is not enough.');
                }
                $product->stock -= $request->quantity;
            } else {
                // ADJUSTMENT
                $product->stock = $request->quantity;
            }

            // SAVE PRODUCT STOCK
            $product->save();

            // CREATE STOCK HISTORY
            StockHistory::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'quantity' => $request->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $product->stock,
                'note' => $request->note,
            ]);

            $typeLabel = match ($request->type) {
                'IN' => 'stock in',
                'OUT' => 'stock out',
                default => 'stock adjustment',
            };

            Activity::log(
                'Inventory',
                'Update',
                "Recorded {$typeLabel} for {$product->product_name}: quantity {$request->quantity}, stock {$stockBefore} to {$product->stock}."
            );

            return redirect()
                ->route('super-admin.inventories.index')
                ->with('success', 'Inventory updated successfully');
        });
    }
}
