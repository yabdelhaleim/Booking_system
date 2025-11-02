<div class="bg-dark text-white p-3 vh-100" style="width: 250px; position: fixed; left:0; top:0; z-index: 1000;">

    <h4 class="mb-4">🏥 Clinic System</h4>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('index') }}">🏠 Dashboard</a>
        </li>

        <li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('appointments.index') }}">📅 Appointments</a>
        </li>

        <li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('patients.index') }}">👤 Patients</a>
        </li>

        <li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('doctors.index') }}">👨‍⚕️ Doctors</a>
        </li>

        <li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('specialties.index') }}">🩺 Specialties</a>
        </li>

        <li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('users.index') }}">👥 Users</a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('reports') }}">📊 Reports</a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('settings') }}">⚙ Settings</a>
        </li>

    </ul>
</div>
