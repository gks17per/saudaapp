<?php

namespace App\Http\Controllers;

use App\Models\sikaproduct;
use Illuminate\Http\Request;

class SikaProductsController extends Controller
{
    public function index()
    {
        $sikap = sikaproduct::latest()->orderBy('name', 'asc')->get();
        return view('sikap.index', compact('sikap'));
    }

    public function create()
    {
        return view('sikap.create');
    }

    // Convert all string values to lowercase and trim
    private function processData($data){
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strtolower($value));
            }
        }
        return $data;
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'name' => 'required|string',
            'packing' => 'nullable|string',
            'group' => 'nullable|string',
            'subgroup' => 'nullable|string',
            // Add validation rules for other fields if needed
        ]);
        $processedData = $this->processData($validatedData);

        // Create a new party
        $sikaproduct = new sikaproduct();
        $sikaproduct->name = $processedData['name'];
        $sikaproduct->packing = $processedData['packing'];
        $sikaproduct->group = $processedData['group'];
        $sikaproduct->subgroup = $processedData['subgroup'];
        $sikaproduct->save();

        return redirect()->route('sikap.index')->with('message', 'Sika Product created successfully!');
    }

    public function edit($id)
    {
        $sikap = sikaproduct::findOrFail($id);
        return view('sikap.edit', compact('sikap'));
    }

    public function update(Request $request, $id)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'name' => 'required|string',
            'packing' => 'nullable|string',
            'group' => 'nullable|string',
            'subgroup' => 'nullable|string',
            // Add validation rules for other fields if needed
        ]);
        $processedData = $this->processData($validatedData);

        $sikaproduct = sikaproduct::findOrFail($id);
        $sikaproduct->name = $processedData['name'];
        $sikaproduct->packing = $processedData['packing'];
        $sikaproduct->group = $processedData['group'];
        $sikaproduct->subgroup = $processedData['subgroup'];
        $sikaproduct->save();

        return redirect()->route('sikap.index')->with('message', 'Sika Product updated successfully!');
    }
}
