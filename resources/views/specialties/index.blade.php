@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-light">📚 إدارة التخصصات</h3>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSpecialtyModal">➕ إضافة تخصص</button>
</div>

<div class="card bg-dark text-light p-3 shadow">
    <table id="specialtiesTable" class="table table-dark table-striped text-center align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم التخصص</th>
                <th>الأطباء المرتبطون</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($specialties as $index => $spec)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $spec->name }}</td>
                    <td>
                        @if($spec->doctors->count() > 0)
                            <ul class="list-unstyled mb-0">
                                @foreach($spec->doctors as $doctor)
                                    <li>
                                        👨‍⚕️ <strong>{{ $doctor->name }}</strong>
                                        <small class="text-info">({{ $doctor->price ?? 'غير محدد' }} ج.م)</small>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-muted">لا يوجد أطباء مرتبطون</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary editBtn" 
                                data-id="{{ $spec->id }}" 
                                data-name="{{ $spec->name }}">
                            ✏️ تعديل
                        </button>

                        <form action="{{ route('specialties.destroy', $spec->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                🗑️ حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">لا توجد تخصصات مضافة بعد</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal: إضافة تخصص -->
<div class="modal fade" id="addSpecialtyModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">➕ إضافة تخصص</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('specialties.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">اسم التخصص</label>
            <input type="text" name="name" class="form-control bg-secondary text-light border-0" required>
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

<!-- Modal: تعديل تخصص -->
<div class="modal fade" id="editSpecialtyModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">✏️ تعديل التخصص</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="editSpecialtyForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">اسم التخصص</label>
            <input type="text" name="name" id="editName" class="form-control bg-secondary text-light border-0" required>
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

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(function() {
        $('#specialtiesTable').DataTable({
            language: {
                search: "بحث:",
                lengthMenu: "عرض _MENU_ صفوف",
                info: "عرض _START_ إلى _END_ من أصل _TOTAL_",
                paginate: { previous: "السابق", next: "التالي" },
                zeroRecords: "لا توجد نتائج مطابقة"
            }
        });

        // فتح مودال التعديل وملء البيانات
        $('.editBtn').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            $('#editName').val(name);
            $('#editSpecialtyForm').attr('action', '/specialties/' + id);
            $('#editSpecialtyModal').modal('show');
        });
    });
</script>

@endsection
