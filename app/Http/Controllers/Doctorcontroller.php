<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class Doctorcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors= Doctor::all();
        return view('doctors.index',compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('doctors.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
           'name'=>'required|string',
            'phone' => 'nullable|string|max:15',
            'price'=>'nullable|numeric',
            'status'=>'nullable|in:active,disable',
            'specialty_id' => 'required|exists:specialties,id',

        ]);
      Doctor::create($request->all());
      return redirect()->route('index')->with('sucsses','تم الاضافه بنجاح');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('doctors.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
     $request->validate([
            'name'=>'required|string',
            'phone'=>'nullable|integer',
            'price'=>'nullable|numeric',
            'status'=>'nullable|in:active,disable',
            'specialty_id' => 'required|exists:specialties,id',

        ]);
        Doctor::updateOrCreate($request->all());   
      return redirect()->route('index')->with('sucsses','تم الاضافه بنجاح');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
              return redirect()->route('index')->with('sucsses','تم الحذف بنجاح');

    }
}
