<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receptionist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'password',
        'status',
    ];
public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Receptionist has many Appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
