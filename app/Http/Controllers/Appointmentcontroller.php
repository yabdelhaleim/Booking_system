<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Specialty;
use Illuminate\Http\Request;

class Appointmentcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
$appointments = Appointment::with(['doctor', 'patient', 'receptionist'])->get();
    $specialties =Specialty::all();    
    $doctors = Doctor::all();       
    $patients =Patient::all();     
    return view('appointments.index', compact('appointments', 'specialties', 'doctors', 'patients'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('appointments.index');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'patient_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        // 'age' => 'required|integer|min:0',
        'doctor_id' => 'required|exists:doctors,id',
        'appointment_date' => 'required|date',
        'appointment_time' => 'required',
        'price' => 'nullable|numeric',
        'status' => 'required|in:pending,completed,cancelled',
    ]);

    $patient =Patient::updateOrCreate(
        ['phone' => $request->phone],
        [
            'name' => $request->patient_name,
            // 'age' => $request->age
        ]
    );

    Appointment::create([
        'patient_id' => $patient->id,
        'doctor_id' => $request->doctor_id,
        'appointment_date' => $request->appointment_date,
        'appointment_time' => $request->appointment_time,
        'price' => $request->price,
        'status' => $request->status,
        'age' => $request->age,

    ]);

    return redirect()->route('appointments.index')
        ->with('success', 'تم إضافة الحجز بنجاح ');
}



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    return view('appointments.index');
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $request->validate([
        'patient_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'appointment_date' => 'required|date',
        'appointment_time' => 'required',
        'price' => 'nullable|numeric',
        'status' => 'required|string'
    ]);

    $appointment = Appointment::findOrFail($id);

    $patient = Patient::updateOrCreate(
        ['phone' => $request->phone],
        ['name' => $request->patient_name]
    );

    $appointment->update([
        'patient_id' => $patient->id,
        'appointment_date' => $request->appointment_date,
        'appointment_time' => $request->appointment_time,
        'price' => $request->price,
        'status' => $request->status,
    ]);

    return redirect()->back()->with('success', 'تم تحديث الحجز بنجاح ');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $appointment = Appointment::findOrFail($id);
    $patient = $appointment->patient; 

    $appointment->delete(); 

    // لو المريض ماعندوش حجوزات تانية احذفه
    if ($patient && $patient->appointments()->count() === 0) {
        $patient->delete();
    }

    return redirect()->back()->with('success', 'تم حذف الحجز بنجاح ');
}
}
