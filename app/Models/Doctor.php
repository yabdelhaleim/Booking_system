<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = ['name', 'phone', 'price', 'status', 'specialty_id'];

    // العلاقة مع Specialty
    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }
}
