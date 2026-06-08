<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Helpers\Activity;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display product list
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // SEARCH
        if ($request->search) {
            $query->where('product_name', 'like', '%' . $request->search . '%')
                ->orWhere('barcode', 'like', '%' . $request->search . '%')
                ->orWhere('sku', 'like', '%' . $request->search . '%');
        }

        // FILTER CATEGORY
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // FILTER STATUS
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(10);

        $categories = Category::all();

        return view('super-admin.product.index', compact(
            'products',
            'categories'
        ));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('super-admin.product.create', compact(
            'categories',
            'suppliers'
        ));
    }

    /**
     * Store new product
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|max:255',
            'barcode' => 'nullable|unique:products,barcode',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',

            'buy_price' => 'required|numeric',
            'sell_price' => 'required|numeric',

            'stock' => 'required|integer',
            'min_stock' => 'required|integer',

            'unit' => 'required',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // UPLOAD IMAGE
        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                ->store('products', 'public');
        }

        $product = Product::create([

            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,

            'product_name' => $request->product_name,

            // AUTO SKU
            'sku' => 'SKU-' . strtoupper(Str::random(8)),

            // AUTO BARCODE
            'barcode' => $request->barcode
                ? $request->barcode
                : rand(100000000000, 999999999999),


            'buy_price' => $request->buy_price,
            'sell_price' => $request->sell_price,

            'stock' => $request->stock,
            'min_stock' => $request->min_stock,

            'unit' => $request->unit,

            'image' => $imagePath,

            'status' => $request->status ?? 'active',

            'description' => $request->description,
        ]);

        Activity::log(
            'Product',
            'Create',
            "Created product {$product->product_name}. SKU: {$product->sku}, stock: {$product->stock} {$product->unit}, sell price: Rp " . number_format($product->sell_price, 0, ',', '.') . "."
        );

        return redirect()
            ->route('super-admin.products.index')
            ->with('success', 'Product created successfully');
    }

    /**
     * Show detail product
     */
    public function show(Product $product)
    {
        return view(
            'super-admin.product.show',
            compact('product')
        );
    }

    /**
     * Show edit form
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('super-admin.product.edit', compact(
            'product',
            'categories',
            'suppliers'
        ));
    }

    /**
     * Update product
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_name' => 'required|max:255',

            'barcode' => 'nullable|unique:products,barcode,' . $product->id,

            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',

            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',

            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',

            'unit' => 'required',

            'status' => 'required|in:active,inactive',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [

            'category_id' => $request->category_id,
            'supplier_id' => $request->supplier_id,

            'product_name' => $request->product_name,

            'barcode' => $request->barcode,

            'buy_price' => $request->buy_price,
            'sell_price' => $request->sell_price,

            'stock' => $request->stock,
            'min_stock' => $request->min_stock,

            'unit' => $request->unit,

            'status' => $request->status,

            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $oldStock = $product->stock;
        $oldPrice = $product->sell_price;

        $product->update($data);

        Activity::log(
            'Product',
            'Update',
            "Updated product {$product->product_name}. Stock: {$oldStock} to {$product->stock}, sell price: Rp " . number_format($oldPrice, 0, ',', '.') . " to Rp " . number_format($product->sell_price, 0, ',', '.') . "."
        );

        return redirect()
            ->route('super-admin.products.index')
            ->with('success', 'Product updated successfully');
    }

    /**
     * Delete product
     */
    public function destroy(Product $product)
    {
        $productName = $product->product_name;

        $product->delete();

        Activity::log(
            'Product',
            'Delete',
            "Deleted product {$productName}."
        );

        return redirect()
            ->route('super-admin.products.index')
            ->with('success', 'Product deleted successfully');
    }

    /**
     * Export products to CSV
     */
    public function export()
    {
        $products = Product::query()->cursor();
        $filename = "products-export-" . date('Y-m-d-H-i-s') . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Product Name', 'SKU', 'Barcode', 'Buy Price', 'Sell Price', 'Stock', 'Min Stock', 'Unit', 'Status', 'Description'];

        $callback = function() use($products, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add BOM to fix UTF-8 in Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->product_name,
                    $product->sku,
                    $product->barcode,
                    $product->buy_price,
                    $product->sell_price,
                    $product->stock,
                    $product->min_stock,
                    $product->unit,
                    $product->status,
                    $product->description,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export products to Excel (XLS Format)
     */
    public function exportExcel()
    {
        $products = Product::with(['category', 'supplier'])->cursor();
        $filename = "products-export-" . date('Y-m-d-H-i-s') . ".xls";

        $headers = [
            "Content-Type"        => "application/vnd.ms-excel",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma"              => "no-cache",
            "Expires"             => "0"
        ];

        $callback = function() use($products) {
            echo '<table border="1">';
            echo '<tr>
                <th style="background-color: #107c41; color: white;">Product Name</th>
                <th style="background-color: #107c41; color: white;">SKU</th>
                <th style="background-color: #107c41; color: white;">Barcode</th>
                <th style="background-color: #107c41; color: white;">Category</th>
                <th style="background-color: #107c41; color: white;">Buy Price</th>
                <th style="background-color: #107c41; color: white;">Sell Price</th>
                <th style="background-color: #107c41; color: white;">Stock</th>
                <th style="background-color: #107c41; color: white;">Unit</th>
                <th style="background-color: #107c41; color: white;">Status</th>
            </tr>';

            foreach ($products as $product) {
                echo "<tr>
                    <td>{$product->product_name}</td>
                    <td>'{$product->sku}</td>
                    <td>'{$product->barcode}</td>
                    <td>" . ($product->category->category_name ?? '-') . "</td>
                    <td>" . number_format($product->buy_price, 0, '', '') . "</td>
                    <td>" . number_format($product->sell_price, 0, '', '') . "</td>
                    <td>{$product->stock}</td>
                    <td>{$product->unit}</td>
                    <td>" . ucfirst($product->status) . "</td>
                </tr>";
            }
            echo '</table>';
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import products from CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), "r");
        
        // Skip header row
        fgetcsv($handle, 1000, ",");

        $importCount = 0;

        DB::transaction(function () use ($handle, &$importCount) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Validasi data minimal: nama produk harus ada
                if (empty($data[0])) continue;

                Product::create([
                    'product_name' => $data[0],
                    'sku'          => !empty($data[1]) ? $data[1] : 'SKU-' . strtoupper(Str::random(8)),
                    'barcode'      => !empty($data[2]) ? $data[2] : rand(100000000000, 999999999999),
                    'buy_price'    => $data[3] ?? 0,
                    'sell_price'   => $data[4] ?? 0,
                    'stock'        => $data[5] ?? 0,
                    'min_stock'    => $data[6] ?? 5,
                    'unit'         => $data[7] ?? 'pcs',
                    'status'       => $data[8] ?? 'active',
                    'description'  => $data[9] ?? null,
                ]);
                $importCount++;
            }
        });

        fclose($handle);

        Activity::log(
            'Product',
            'Import',
            "Imported {$importCount} products from CSV."
        );

        return redirect()->back()->with('success', "Successfully imported {$importCount} products.");
    }
}
