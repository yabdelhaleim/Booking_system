@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-light">📅 إدارة الحجوزات</h3>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAppointmentModal">➕ إضافة حجز</button>
</div>

<div class="card bg-dark text-light p-3 shadow">
    <table id="appointmentsTable" class="table table-dark table-striped text-center align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المريض</th>
                <th>الهاتف</th>
                <th>التخصص</th>
                <th>الدكتور</th>
                <th>التاريخ</th>
                <th>الوقت</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $app)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $app->patient->name ?? '-' }}</td>
                <td>{{ $app->patient->phone ?? '-' }}</td>
                <td>{{ $app->doctor->specialty->name ?? '-' }}</td>
                <td>{{ $app->doctor->name ?? '-' }}</td>
                <td>{{ $app->appointment_date }}</td>
                <td>{{ $app->appointment_time }}</td>
                <td>{{ $app->price ?? '-' }}</td>
                <td>
                    @switch($app->status)
                        @case('pending')
                            <span class="badge bg-warning text-dark">قيد الانتظار</span>
                            @break
                        @case('completed')
                            <span class="badge bg-success">مكتمل</span>
                            @break
                        @case('cancelled')
                            <span class="badge bg-danger">ملغي</span>
                            @break
                        @default
                            -
                    @endswitch
                </td>
                <td>
                    <button class="btn btn-sm btn-primary editBtn"
                        data-id="{{ $app->id }}"
                        data-patient="{{ $app->patient->name ?? '' }}"
                        data-phone="{{ $app->patient->phone ?? '' }}"
                        data-doctor="{{ $app->doctor_id }}"
                        data-specialty="{{ $app->doctor->specialty_id ?? '' }}"
                        data-date="{{ $app->appointment_date }}"
                        data-time="{{ $app->appointment_time }}"
                        data-price="{{ $app->price }}"
                        data-status="{{ $app->status }}">
                        ✏️ تعديل
                    </button>

                    <form action="{{ route('appointments.destroy', $app->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️ حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- ✅ Modal: إضافة حجز -->
<div class="modal fade" id="addAppointmentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">➕ إضافة حجز جديد</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('appointments.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">اسم المريض</label>
              <input type="text" name="patient_name" class="form-control bg-secondary text-light border-0" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">الهاتف</label>
              <input type="text" name="phone" class="form-control bg-secondary text-light border-0" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">التخصص</label>
              <select id="specialtySelect" name="specialty_id" class="form-control bg-secondary text-light border-0" required>
                <option value="">اختر التخصص</option>
                @foreach($specialties as $spec)
                    <option value="{{ $spec->id }}">{{ $spec->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">الدكتور</label>
              <select id="doctorSelect" name="doctor_id" class="form-control bg-secondary text-light border-0" required>
                <option value="">اختر الدكتور</option>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" data-specialty="{{ $doc->specialty_id }}">{{ $doc->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">التاريخ</label>
              <input type="date" name="appointment_date" class="form-control bg-secondary text-light border-0" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">الوقت</label>
              <input type="time" name="appointment_time" class="form-control bg-secondary text-light border-0" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">السعر</label>
              <input type="number" name="price" class="form-control bg-secondary text-light border-0">
            </div>
            <div class="col-md-6">
  <label class="form-label">العمر</label>
  <input type="number" name="age" class="form-control bg-secondary text-light border-0" min="0" required>
</div>

            <div class="col-md-6">
              <label class="form-label">الحالة</label>
              <select name="status" class="form-control bg-secondary text-light border-0">
                <option value="pending">قيد الانتظار</option>
                <option value="completed">مكتمل</option>
                <option value="cancelled">ملغي</option>
              </select>
            </div>
          </div>
        </div>

        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
          <button type="submit" class="btn btn-success">💾 حفظ</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ✅ Modal: تعديل -->
<div class="modal fade" id="editAppointmentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">✏️ تعديل الحجز</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="editAppointmentForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label>اسم المريض</label>
              <input type="text" id="editPatient" name="patient_name" class="form-control bg-secondary text-light border-0">
            </div>
            <div class="col-md-6">
              <label>الهاتف</label>
              <input type="text" id="editPhone" name="phone" class="form-control bg-secondary text-light border-0">
            </div>
            <div class="col-md-6">
              <label>التاريخ</label>
              <input type="date" id="editDate" name="appointment_date" class="form-control bg-secondary text-light border-0">
            </div>
            <div class="col-md-6">
              <label>الوقت</label>
              <input type="time" id="editTime" name="appointment_time" class="form-control bg-secondary text-light border-0">
            </div>
            <div class="col-md-6">
              <label>السعر</label>
              <input type="number" id="editPrice" name="price" class="form-control bg-secondary text-light border-0">
            </div>
            <div class="col-md-6">
              <label>الحالة</label>
              <select id="editStatus" name="status" class="form-control bg-secondary text-light border-0">
                <option value="pending">قيد الانتظار</option>
                <option value="completed">مكتمل</option>
                <option value="cancelled">ملغي</option>
              </select>
            </div>
          </div>
        </div>

        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
          <button type="submit" class="btn btn-primary">💾 تحديث</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ✅ Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function() {
    // جدول البيانات
    $('#appointmentsTable').DataTable({
        autoWidth: false,
        language: {
            search: "🔍 بحث:",
            lengthMenu: "عرض _MENU_ صفوف",
            info: "عرض _START_ إلى _END_ من أصل _TOTAL_",
            paginate: { previous: "السابق", next: "التالي" },
            zeroRecords: "لا توجد نتائج مطابقة"
        }
    });

    // تصفية الدكاترة حسب التخصص
    $('#specialtySelect').on('change', function() {
        var selectedSpec = $(this).val();
        $('#doctorSelect option').hide();
        $('#doctorSelect option[value=""]').show();
        $('#doctorSelect option[data-specialty="' + selectedSpec + '"]').show();
        $('#doctorSelect').val('');
    });

    // زر التعديل
    $('.editBtn').on('click', function() {
        const id = $(this).data('id');
        $('#editPatient').val($(this).data('patient'));
        $('#editPhone').val($(this).data('phone'));
        $('#editDate').val($(this).data('date'));
        $('#editTime').val($(this).data('time'));
        $('#editPrice').val($(this).data('price'));
        $('#editStatus').val($(this).data('status'));
        $('#editAppointmentForm').attr('action', '/appointments/' + id);
        $('#editAppointmentModal').modal('show');
    });
});
</script>
@endsection
