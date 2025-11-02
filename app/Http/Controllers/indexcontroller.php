<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;

class IndexController extends Controller
{
   public function index()
{
    $patientsVisited = Appointment::whereDate('appointment_date', today())->count();

    $appointmentsToday = Appointment::whereDate('appointment_date', today())->count();

    $doctorsCount = Doctor::count();

    return view('index', compact('patientsVisited', 'appointmentsToday', 'doctorsCount'));
}
}
