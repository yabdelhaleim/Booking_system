<!-- resources/views/users/index.blade.php -->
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

<div class="d-flex justify-content-between mb-3">
    <h3>👥 موظفين الاستقبال</h3>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">➕ إضافة مستخدم</button>
</div>

<div class="card-box p-3">
    <table id="usersTable" class="table table-dark table-striped text-center align-middle" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>اسم المستخدم</th>
                <th>الحالة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users ?? [] as $i => $user)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->username }}</td>
                <td><span class="badge {{ $user->status=='Active' ? 'bg-success' : 'bg-secondary' }}">{{ $user->status }}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary">تعديل</button>
                    <button class="btn btn-sm btn-danger">حذف</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title">➕ إضافة مستخدم</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form>
        <div class="modal-body">
          <div class="mb-2">
            <label>اسم الموظف</label>
            <input type="text" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>كلمة المرور</label>
            <input type="password" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>الحالة</label>
            <select class="form-control">
                <option value="Active">Active</option>
                <option value="Disabled">Disabled</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
          <button class="btn btn-success">حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function(){ $('#usersTable').DataTable(); });
</script>
@endsection
