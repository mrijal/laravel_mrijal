<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->data;
        $data['patients'] = \App\Models\Patient::with('hospital')->get();
        $data['hospitals'] = \App\Models\Hospital::all();
        return view('patient', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = $this->data;
        $data['hospitals'] = \App\Models\Hospital::all();
        return view('patient_add', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'hospital_id' => 'nullable|exists:hospitals,id',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            $patient = new \App\Models\Patient();
            $patient->hospital_id = $request->hospital_id;
            $patient->name = $request->name;
            $patient->address = $request->address;
            $patient->phone = $request->phone;
            $patient->save();
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Failed to create patient: ' . $e->getMessage()]);
        }

        return redirect()->route('patients.index')->with('success', 'Patient created successfully.');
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
        $patient = \App\Models\Patient::find($id);
        return response()->json($patient);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // edit by ajax return json
        $request->validate([
            'hospital_id' => 'nullable|exists:hospitals,id',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            $patient = \App\Models\Patient::find($id);
            if (!$patient) {
                return response()->json(['error' => 'Patient not found'], 404);
            }
            $patient->hospital_id = $request->hospital_id;
            $patient->name = $request->name;
            $patient->address = $request->address;
            $patient->phone = $request->phone;
            $patient->save();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update patient: ' . $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'message' => 'Patient updated successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // delete by ajax 
        try {
            $patient = \App\Models\Patient::find($id);
            if (!$patient) {
                return response()->json(['error' => 'Patient not found'], 404);
            }
            $patient->delete();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete patient: ' . $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'message' => 'Patient deleted successfully.']);
    }

    // ajax function to get patients by hospital id
    public function ajaxPatient(Request $request)
    {
        $hospital_id = $request->query('hospital_id', 'all');
        // if hospital_id is null return all
        if ($hospital_id == 'all') {
            $patients = \App\Models\Patient::with('hospital')->get();
            return response()->json($patients);
        }
        
        $patients = \App\Models\Patient::with('hospital')->where('hospital_id', $hospital_id)->get();
        return response()->json($patients);
    }
}
