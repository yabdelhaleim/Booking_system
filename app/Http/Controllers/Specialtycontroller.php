<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use Illuminate\Http\Request;

class Specialtycontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $specialties = Specialty::with('doctors')->get();

        return view('specialties.index',compact('specialties'));        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('specialties.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name=>required|string']); 
        Specialty::create($request->all());
        return redirect()->route('index')->with('sucsses','تم الاضافه بنجاح');
    }

    /**
     * Display the specified resource.
     */
   
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('specialties.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name=>required|string']); 
         $specialty=Specialty::findOrFail($id);
        $specialty->update([
            'name'=>$request->name,
        ]);
        return redirect()->route('index')->with('sucsses','تم الاضافه بنجاح');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Specialty $specialty)
    {
        $specialty->delete();
         return redirect()->route('index')->with('sucsses','تم الحذف بنجاح');

    }
}
