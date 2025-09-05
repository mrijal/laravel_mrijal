<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->data;
        $data['hospitals'] = \App\Models\Hospital::all();
        return view('hospital', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = $this->data;
        return view('hospital_add', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $hospital = new \App\Models\Hospital();
        $hospital->name = $request->name;
        $hospital->address = $request->address;
        $hospital->email = $request->email;
        $hospital->phone = $request->phone;
        $hospital->save();

        return redirect()->route('hospitals.index')->with('success', 'Hospital created successfully.');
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
        // return ajax data
        $hospital = \App\Models\Hospital::find($id);
        return response()->json($hospital);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // edit with ajax , return json
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            $hospital = \App\Models\Hospital::find($id);
            if (!$hospital) {
                return response()->json(['success' => false, 'message' => 'Hospital not found.'], 404);
            }

            $hospital->name = $request->name;
            $hospital->address = $request->address;
            $hospital->email = $request->email;
            $hospital->phone = $request->phone;
            $hospital->save();
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating hospital.'], 500);
        }        

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // return ajax status
        try {
            $hospital = \App\Models\Hospital::find($id);
            if (!$hospital) {
                return response()->json(['success' => false, 'message' => 'Hospital not found.'], 404);
            }
            $hospital->delete();
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting hospital.'], 500);
        }
        return response()->json(['success' => true]);
    }
    
    public function ajaxHospital(Request $request)
    {
        $hospitals = \App\Models\Hospital::all();
        return response()->json($hospitals);
    }
}
