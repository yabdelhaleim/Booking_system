<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Receptionist;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;

class BookingSeeder extends Seeder
{
    public function run()
    {
        // ==========================
        // إنشاء ريسبشنست + User
        // ==========================
        $userReception = User::updateOrCreate(
            ['email' => 'reception_user@example.com'],
            [
                'name' => 'Reception User',
                'password' => Hash::make('password123')
            ]
        );

        $receptionist = Receptionist::updateOrCreate(
            ['email' => 'reception@example.com'],
            [
                'name' => 'محمد علي',
                'password' => Hash::make('password123'),
                'status' => 'active',
                'user_id' => $userReception->id
            ]
        );

        // ==========================
        // إنشاء دكاترة
        // ==========================
        $doctor1 = Doctor::updateOrCreate(
            ['phone' => 1000000001],
            [
                'name' => 'د. أحمد محمد',
                'price' => 300,
                'status' => 'active',
                'specialty_id' => 1
            ]
        );

        $doctor2 = Doctor::updateOrCreate(
            ['phone' => 1000000002],
            [
                'name' => 'د. سامي حسين',
                'price' => 350,
                'status' => 'active',
                'specialty_id' => 2
            ]
        );

        // ==========================
        // إنشاء مرضى
        // ==========================
        $patient1 = Patient::updateOrCreate(
            ['phone' => 1111111111],
            [
                'name' => 'أحمد علي',
                'age' => 30,
            ]
        );

        $patient2 = Patient::updateOrCreate(
            ['phone' => 1222222222],
            [
                'name' => 'مريم خالد',
                'age' => 25,
            ]
        );

        // ==========================
        // إنشاء مواعيد
        // ==========================
        Appointment::updateOrCreate(
            [
                'doctor_id' => $doctor1->id,
                'patient_id' => $patient1->id,
                'appointment_date' => '2025-11-02 16:05:43',
            ],
            [
                'receptionist_id' => $receptionist->id,
                'price' => $doctor1->price,
                'status' => 'pending',
                'notes' => 'زيارة أولى',
                'age' => $patient1->age
            ]
        );

        Appointment::updateOrCreate(
            [
                'doctor_id' => $doctor2->id,
                'patient_id' => $patient2->id,
                'appointment_date' => '2025-11-03 16:05:43',
            ],
            [
                'receptionist_id' => $receptionist->id,
                'price' => $doctor2->price,
                'status' => 'pending',
                'notes' => 'متابعة',
                'age' => $patient2->age
            ]
        );
    }
}
