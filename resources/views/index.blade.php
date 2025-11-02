@extends('layouts.app')

@section('content')

<h3>📊 لوحة التحكم</h3>

<div class="row g-3 mt-3">
    <div class="col-md-3">
        <div class="card bg-info text-dark p-3 text-center">
            <h5>عدد المرضى اليوم</h5>
            <h2>{{ $patientsVisited }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3 text-center">
            <h5>عدد الحجوزات اليوم</h5>
            <h2>{{ $appointmentsToday }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-dark p-3 text-center">
            <h5>عدد الأطباء المتواجدين</h5>
            <h2>{{ $doctorsCount }}</h2>
        </div>
    </div>

    <div class="col-md-3 d-flex align-items-center justify-content-center">
        <button class="btn btn-success btn-lg w-100" onclick="addQuickAppointment()">➕ إضافة حجز سريع</button>
    </div>
</div>

@endsection

@section('scripts')
<script>

</script>
@endsection
