<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::with('appointments.doctor.specialty')->get();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.index'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string',
            'age'=>'nullable|integer',
            'phone'=>'nullable|string',
            'gender'=>'nullable|in:male,female',
        ]);

        Patient::create($request->all());

        return redirect()->route('patients.index')->with('success', 'تم إضافة المريض بنجاح');
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.index', compact('patients')); 
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'=>'required|string',
            'age'=>'nullable|integer',
            'phone'=>'nullable|string',
            'gender'=>'nullable|in:male,female',
        ]);

        $patient = Patient::findOrFail($id);
        $patient->update($request->all());

        return redirect()->route('patients.index')->with('success', 'تم تحديث بيانات المريض بنجاح');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'تم حذف المريض بنجاح');
    }
}
