<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PlantController extends Controller
{

//-------------------------------------------------------------------------------------------------------

    public function index()
    {
        $plants = Plant::orderBy('plant_name', 'asc')->get();
        return view('plant.index', compact('plants'));
    }

//-------------------------------------------------------------------------------------------------------

    public function brands($id)
    {
        $plant_id = $id;
        $brands = Brand::where('plant_id', $id)->get();
        //dd($brands);
        return view('plant.brand', compact('brands','plant_id'));
    }


//-------------------------------------------------------------------------------------------------------


    public function edit_brand(Brand $brand)
    {
        $plants = Plant::pluck('plant_name', 'id');
        return view('plant.edit_brand', compact('brand', 'plants'));
    }


//-------------------------------------------------------------------------------------------------------

    public function toggleStatus(Plant $plant)
    {
        $status = $plant->status == 1? 0 : 1;
        $plant->status = $status;
        $plant->save();
        $message = $status == 1? 'Plant '.strtoupper($plant->plant_name).' activated successfully!' : 'Plant '.strtoupper($plant->plant_name).' deactivated successfully!';
        return redirect()->back()->with('success', $message);
    }

//-------------------------------------------------------------------------------------------------------

    public function toggleBrandStatus(Brand $brand)
    {
        $status = $brand->status == 1 ? 0 : 1;
        $brand->status = $status;
        $brand->save();
        $message = $status == 1 ? 'Brand ('.strtoupper($brand->name).') activated successfully!' : 'Brand '.strtoupper($brand->name).' deactivated successfully!';
        return redirect()->back()->with('success', $message);
    }

//-------------------------------------------------------------------------------------------------------

    // Convert all string values to lowercase and trim
    private function processData($data){
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strtolower($value));
            }
        }
        return $data;
    }

//-------------------------------------------------------------------------------------------------------

    public function brand_store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'plant_id' => 'required|integer', // added plant_id validation
            'description' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $processedData = $this->processData($data);

        $brand = new Brand();
        $brand->name = $processedData['name'];
        $brand->plant_id = $processedData['plant_id'];
        $brand->description = $processedData['description'];
        $brand->status = 1; // default status, you can adjust according to your needs

        if ($brand->save()) {
            return redirect()->route('plant.index')->with('message', 'Brand Added successfully!')->with('type', 'success');
        } else {
            return redirect()->back()->with('error', 'Failed to create brand!');
        }
    }

//-------------------------------------------------------------------------------------------------------

public function store(Request $request)
{
    try {
        $validatedData = $request->validate([
            'plant_name' => 'required|string|unique:plants,plant_name,NULL,id,city,'.$request->input('city'),
            'description' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'brand' => 'required|array',
            'brand.*' => 'required|string', // validate each brand input
        ]);

        $processedData = $this->processData($validatedData);

        DB::beginTransaction();

        $plant = Plant::create([
            'plant_name' => $processedData['plant_name'],
            'description' => $processedData['description'],
            'city' => $processedData['city'],
            'state' => $processedData['state'],
        ]);

        foreach ($processedData['brand'] as $brandName) {
            Brand::create([
                'name' => $brandName,
                'description' => '',
                'plant_id' => $plant->id,
            ]);
        }

        DB::commit();

        return redirect()->route('plant.index')->with('message', 'Plant created successfully!')->with('type', 'success');
    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        Log::error('Error validating request:', ['error' => $e->getMessage()]);
        return redirect()->back()->withErrors($e->validator)->withInput();
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating plant or brand:', ['error' => $e->getMessage()]);
        return redirect()->route('plant.index')->with('message', 'Error occurred!')->with('type', 'danger');
    }
}

//-------------------------------------------------------------------------------------------------------

    public function edit(Plant $plant)
    {
        $plant->load('brands'); // Eager load the brands relationship
        return view('plant.edit', compact('plant'));
    }

//-------------------------------------------------------------------------------------------------------

    public function update(Request $request, $id)
    {
        $plant = Plant::find($id);
        $request->validate([
            'plant_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
        ]);
        $data = $request->all();
        $processedData = $this->processData($data);
        $plant->plant_name = $processedData['plant_name'];
        $plant->description = $processedData['description'];
        $plant->city = $processedData['city'];
        $plant->state = $processedData['state'];
        $plant->save();
        return redirect()->route('plant.index')->with('success', 'Plant updated successfully!');
    }


//-------------------------------------------------------------------------------------------------------

    public function update_brand(Request $request, $id)
    {
        $brand = Brand::find($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'plant_id' => 'required',
            'description' => 'nullable|string',
            'status' => 'required',
        ]);

        $data = $request->all();
        $processedData = $this->processData($data);

        $brand->name = $processedData['name'];
        $brand->plant_id = $processedData['plant_id'];
        $brand->description = $processedData['description'];
        $brand->status = $processedData['status'];
        $brand->save();

        return redirect()->route('plant.index')->with('success', 'Brand updated successfully!');
    }

//-------------------------------------------------------------------------------------------------------


}
