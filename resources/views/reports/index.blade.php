<!-- resources/views/reports/index.blade.php -->
@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@php
$patients = $patients ?? [];
$doctors = $doctors ?? [];
$specialties = $specialties ?? [];
$users = $users ?? [];
$reports = $reports ?? [];
$appointments = $appointments ?? [];
@endphp

<h3 class="mb-4">📊 التقارير</h3>

<div class="card-box p-3 mb-3">
    <form class="row g-3">
        <div class="col-md-3">
            <label>الدكتور</label>
            <select class="form-control">
                <option>كل الأطباء</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>التخصص</label>
            <select class="form-control">
                <option>كل التخصصات</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>من تاريخ</label>
            <input type="date" class="form-control">
        </div>
        <div class="col-md-3">
            <label>إلى تاريخ</label>
            <input type="date" class="form-control">
        </div>
        <div class="col-12 text-end mt-2">
            <button class="btn btn-success">تصفية</button>
            <button class="btn btn-secondary">تصدير PDF</button>
            <button class="btn btn-secondary">تصدير Excel</button>
        </div>
    </form>
</div>

<div class="card-box p-3">
    <table id="reportsTable" class="table table-dark table-striped text-center align-middle" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>الدكتور</th>
                <th>عدد المرضى</th>
                <th>الإيراد اليومي</th>
                <th>الإيراد الشهري</th>
                <th>الحجوزات اليومية</th>
                <th>الحجوزات الملغية</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports ?? [] as $i => $report)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $report->doctor->name ?? '-' }}</td>
                <td>{{ $report->patients_count }}</td>
                <td>{{ $report->daily_revenue }}</td>
                <td>{{ $report->monthly_revenue }}</td>
                <td>{{ $report->daily_appointments }}</td>
                <td>{{ $report->cancelled_appointments }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function(){ $('#reportsTable').DataTable(); });
</script>
@endsection
