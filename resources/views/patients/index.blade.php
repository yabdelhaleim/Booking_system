@extends('layouts.app')

@section('content')
<h3 class="mb-4">🧑‍⚕️ المرضى</h3>

<div class="mb-3 text-end">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPatientModal">➕ إضافة مريض</button>
</div>

<table class="table table-dark table-hover rounded" id="patientsTable">
    <thead>
        <tr>
            <th>الاسم</th>
            <th>الهاتف</th>
            <th>العمر</th>
            <th>النوع</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($patients as $patient)
        <tr>
            <td>{{ $patient->name }}</td>
            <td>{{ $patient->phone }}</td>
            <td>{{ $patient->age ?? '-' }}</td>
            <td>{{ $patient->gender ?? '-' }}</td>
            <td>
                <!-- History Button -->
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#historyModal-{{ $patient->id }}">
                    History
                </button>

                <!-- Delete Form -->
                <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف المريض؟')">حذف</button>
                </form>
            </td>
        </tr>

        <!-- History Modal -->
        <div class="modal fade" id="historyModal-{{ $patient->id }}" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content p-3">
              <h5>التاريخ الطبي للمريض: {{ $patient->name }}</h5>
              @if($patient->appointments->count())
                <ul>
                    @foreach($patient->appointments as $appointment)
                        <li>
                            {{ $appointment->date }} - 
                            {{ $appointment->doctor->name ?? '-' }} - 
                            {{ $appointment->specialty->name ?? '-' }}
                        </li>
                    @endforeach
                </ul>
              @else
                <p>لا توجد كشوفات لهذا المريض.</p>
              @endif
              <div class="text-end">
                <button class="btn btn-primary" data-bs-dismiss="modal">إغلاق</button>
              </div>
            </div>
          </div>
        </div>

        @endforeach
    </tbody>
</table>

<!-- Add Patient Modal -->
<div class="modal fade" id="addPatientModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <h5>إضافة مريض جديد</h5>
      <form action="{{ route('patients.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">الاسم</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="ادخل الاسم" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">الهاتف</label>
            <input type="text" name="phone" id="phone" class="form-control" placeholder="ادخل رقم الهاتف">
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">العمر</label>
            <input type="number" name="age" id="age" class="form-control" placeholder="ادخل العمر">
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">النوع (Gender)</label>
            <select class="form-control" name="gender" id="gender">
                <option value="">اختر النوع</option>
                <option value="male">ذكر</option>
                <option value="female">أنثى</option>
            </select>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary">حفظ</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    $('#patientsTable').DataTable();
});
</script>
@endsection
