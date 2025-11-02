<!-- resources/views/doctors/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- ✅ عرض رسالة النجاح --}}
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- ✅ عرض أخطاء التحقق --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h3 class="mb-4 text-center">👨‍⚕️ الأطباء</h3>

    <div class="mb-3 text-end">
        <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#addDoctorModal">➕ إضافة دكتور</button>
    </div>

    {{-- ✅ جدول الأطباء --}}
    <table class="table table-dark table-hover table-striped rounded" id="doctorsTable">
        <thead class="table-secondary text-dark">
            <tr>
                <th>الاسم</th>
                <th>التخصص</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($doctors as $doctor)
                <tr>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->specialty->name ?? 'غير محدد' }}</td>
                    <td>{{ $doctor->price }}</td>
                    <td>
                        <span class="badge {{ $doctor->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $doctor->status == 'active' ? 'متاح' : 'غير متاح' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-primary btn-sm">تعديل</a>
                        <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">لا يوجد أطباء حالياً</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- ✅ نافذة الإضافة -->
    <div class="modal fade" id="addDoctorModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content p-4 rounded-4 bg-dark text-light">
                <h5 class="mb-3">➕ إضافة دكتور جديد</h5>
                <form action="{{ route('doctors.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>الاسم</label>
                        <input name="name" type="text" class="form-control bg-secondary text-light border-0" value="{{ old('name') }}">
                    </div>

                    <div class="mb-3">
                        <label>الهاتف</label>
                        <input name="phone" type="number" class="form-control bg-secondary text-light border-0" value="{{ old('phone') }}">
                    </div>

                    <div class="mb-3">
                        <label>التخصص</label>
                        <select name="specialty_id" class="form-control bg-secondary text-light border-0">
                            <option value="">-- اختر التخصص --</option>
                            @foreach(\App\Models\Specialty::all() as $specialty)
                                <option value="{{ $specialty->id }}" {{ old('specialty_id') == $specialty->id ? 'selected' : '' }}>
                                    {{ $specialty->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>السعر</label>
                        <input name="price" type="number" class="form-control bg-secondary text-light border-0" value="{{ old('price') }}">
                    </div>

                    <div class="mb-3">
                        <label>الحالة</label>
                        <select name="status" class="form-control bg-secondary text-light border-0">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>متاح</option>
                            <option value="disable" {{ old('status') == 'disable' ? 'selected' : '' }}>غير متاح</option>
                        </select>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">💾 حفظ</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
$(document).ready(function(){
    $('#doctorsTable').DataTable({
        responsive: true,
        columnDefs: [{ targets: '_all', className: 'align-middle' }]
    });
});
</script>
@endsection
