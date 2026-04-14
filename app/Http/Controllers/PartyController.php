<?php

namespace App\Http\Controllers;

use App\Models\Party;
use Illuminate\Http\Request;

class PartyController extends Controller
{
    public function index()
    {
        $parties = Party::orderBy('name')->latest()->get();
        return view('party.index', compact('parties'));
    }

    public function create()
    {
        return view('party.create');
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
            'address' => 'required|string',
            'gst' => 'nullable|string|size:15|unique:parties',
            'email_id' => 'nullable|email|unique:parties',
            'number' => 'nullable|digits:10|unique:parties',
            'state' => 'required|string',
            'type' => 'nullable|string',
            // Add validation rules for other fields if needed
        ]);
        $processedData = $this->processData($validatedData);

        // Create a new party
        $party = new Party();
        $party->name = $processedData['name'];
        $party->address = $processedData['address'];
        $party->gst = $processedData['gst'];
        //$party->email_id = $processedData['email_id'];
        //$party->number = $processedData['number'];
        $party->state = $processedData['state'];
        $party->type = $processedData['type'];
        $party->save();

        return redirect()->route('party.index')->with('message', 'Party created successfully!');
    }

    public function edit($id)
    {
        $parties = Party::findOrFail($id);
        return view('party.edit', compact('parties'));
    }

    public function update(Request $request, $id)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'gst' => 'nullable|string|unique:parties,gst,'.$id,
            'email_id' => 'nullable|email|unique:parties,email_id,'.$id,
            'number' => 'nullable|string|unique:parties,number,'.$id,
            'state' => 'required|string',
            'type' => 'nullable|string',
            // Add validation rules for other fields if needed
        ]);
        $processedData = $this->processData($validatedData);

        $party = Party::findOrFail($id);
        $party->name = $processedData['name'];
        $party->address = $processedData['address'];
        $party->gst = $processedData['gst'];
        //$party->email_id = $processedData['email_id'];
        //$party->number = $processedData['number'];
        $party->type = $processedData['type'];
        $party->state = $processedData['state'];
        $party->save();

        return redirect()->route('party.index')->with('message', 'Party updated successfully!');
    }

    // This method will be used for AJAX search of parties
    public function searchPartiesSimple(Request $request)
    {
        $search = $request->input('q');

        $parties = Party::where('name', 'like', "%{$search}%")
            ->orderBy('name')
            ->limit(30)
            ->get(['id', 'name']);

        return response()->json($parties);
    }

    public function searchParties(Request $request)
    {
        $search = $request->input('q');

        $words = explode(' ', trim($search));

        $parties = Party::query()
            ->where(function ($query) use ($words) {
                foreach ($words as $word) {
                    $query->where('name', 'like', "%{$word}%");
                }
            })
            ->orderBy('name')
            ->limit(50)
            ->get(['id', 'name', 'state']);

        return response()->json($parties);
    }
}
