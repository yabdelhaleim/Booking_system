<!-- resources/views/settings/index.blade.php -->
@extends('layouts.app')
@section('content')
@php
$patients = $patients ?? [];
$doctors = $doctors ?? [];
$specialties = $specialties ?? [];
$users = $users ?? [];
$reports = $reports ?? [];
$appointments = $appointments ?? [];
@endphp

<div class="card-box p-4">
    <h3 class="mb-4">⚙️ الإعدادات</h3>
    <form>
        <div class="mb-3">
            <label>سعر الكشف الافتراضي</label>
            <input type="number" class="form-control" placeholder="أدخل السعر">
        </div>
        <div class="mb-3">
            <label>إعدادات الطباعة</label>
            <textarea class="form-control" rows="3" placeholder="أدخل إعدادات الطباعة"></textarea>
        </div>
        <div class="mb-3">
            <label>شعار العيادة</label>
            <input type="file" class="form-control">
        </div>
        <div class="text-end">
            <button class="btn btn-success">حفظ التغييرات</button>
        </div>
    </form>
</div>
@endsection
