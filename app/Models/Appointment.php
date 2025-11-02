<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'receptionist_id',
        'appointment_date',
        'status',
        'notes',
        'price',
    ];

    // Appointment belongs to Doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    // Appointment belongs to Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Appointment belongs to Receptionist
    public function receptionist()
    {
        return $this->belongsTo(Receptionist::class);
    }
}
