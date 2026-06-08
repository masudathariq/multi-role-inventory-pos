<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Activity;
use App\Models\Supplier;

class SupplierController extends Controller
{
    /**
     * Display supplier list
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // SEARCH
        if ($request->search) {

            $query->where('supplier_name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');

        }

        $suppliers = $query->latest()->paginate(10);

        return view('super-admin.suppliers.index', compact('suppliers'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('super-admin.suppliers.create');
    }

    /**
     * Store supplier
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required|max:255',
            'phone' => 'nullable|max:20',
            'email' => 'nullable|email',
        ]);

        $supplier = Supplier::create([
            'supplier_name' => $request->supplier_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        Activity::log(
            'Supplier',
            'Create',
            "Created supplier {$supplier->supplier_name}."
        );

        return redirect()
            ->route($this->supplierRoutePrefix() . '.suppliers.index')
            ->with('success', 'Supplier created successfully');
    }

    /**
     * Show supplier detail
     */
    public function show(Supplier $supplier)
    {
        return view('super-admin.suppliers.show', compact('supplier'));
    }

    /**
     * Show edit form
     */
    public function edit(Supplier $supplier)
    {
        return view('super-admin.suppliers.edit', compact('supplier'));
    }

    /**
     * Update supplier
     */
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'supplier_name' => 'required|max:255',
            'phone' => 'nullable|max:20',
            'email' => 'nullable|email',
        ]);

        $oldName = $supplier->supplier_name;

        $supplier->update([
            'supplier_name' => $request->supplier_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        Activity::log(
            'Supplier',
            'Update',
            "Updated supplier {$oldName} to {$supplier->supplier_name}."
        );

        return redirect()
            ->route($this->supplierRoutePrefix() . '.suppliers.index')
            ->with('success', 'Supplier updated successfully');
    }

    /**
     * Delete supplier
     */
    public function destroy(Supplier $supplier)
    {
        $supplierName = $supplier->supplier_name;

        $supplier->delete();

        Activity::log(
            'Supplier',
            'Delete',
            "Deleted supplier {$supplierName}."
        );

        return redirect()
            ->route($this->supplierRoutePrefix() . '.suppliers.index')
            ->with('success', 'Supplier deleted successfully');
    }

    protected function supplierRoutePrefix(): string
    {
        return str_replace('_', '-', auth()->user()->role ?? 'super_admin');
    }
}
