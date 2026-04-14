<?php

namespace App\Http\Controllers;

use App\Models\BpdProduct;
use Illuminate\Http\Request;

class BpdProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bpdps = BpdProduct::orderBy('unit', 'asc')->get();
        return view('bpd_products.index', compact('bpdps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'packaging' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'rlp' => 'nullable|numeric',
            'mrp' => 'nullable|numeric',
        ]);

        $product = BpdProduct::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = BpdProduct::findOrFail($id);

        $validated = $request->validate([
            'product_name' => 'sometimes|string|max:255',
            'packaging' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'rlp' => 'nullable|numeric',
            'mrp' => 'nullable|numeric',
        ]);

        $product->update($validated);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = BpdProduct::findOrFail($id);
        $product->delete();


    }
}
