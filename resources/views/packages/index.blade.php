@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 1200px;">
    <!-- زر الرجوع للداشبورد -->
    <div class="mb-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted fw-semibold small d-inline-flex align-items-center gap-1">
            ← الرجوع للوحة التحكم الرئيسية
        </a>
    </div>

    <div class="row mb-4 align-items-center">
        <div class="col-12">
            <h3 class="fw-bold m-0 text-dark">📦 إدارة باقات واشتراكات الجيم</h3>
            <p class="text-muted small m-0">إضافة وعرض باقات العضوية والحصص المتاحة.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <!-- نموذج إضافة باقة -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold m-0 text-dark">➕ إضافة باقة جديدة</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('packages.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اسم الباقة</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3" required placeholder="مثال: اشتراك شهر صالة">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">نوع الباقة</label>
                            <select name="type" class="form-control rounded-pill px-3" required>
                                <option value="gym">صالة فقط</option>
                                <option value="sessions">حصص فقط (مخصص)</option>
                                <option value="both">صالة + حصص</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">السعر (ج.م)</label>
                            <input type="number" step="0.01" name="price" class="form-control rounded-pill px-3" required placeholder="0.00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">مدة الباقة بالأيام</label>
                            <input type="number" name="duration_days" class="form-control rounded-pill px-3" value="30" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">رصيد الحصص (لو الباقة بحصص)</label>
                            <input type="number" name="sessions_count" class="form-control rounded-pill px-3" placeholder="اختياري">
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-pill fw-bold py-2">حفظ الباقة</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- جدول عرض الباقات -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold m-0 text-dark">📋 قائمة الباقات المتاحة</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="py-3 text-start ps-4">اسم الباقة</th>
                                <th class="py-3">النوع</th>
                                <th class="py-3">السعر</th>
                                <th class="py-3">المدة</th>
                                <th class="py-3">الحصص</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packages as $pkg)
                                <tr>
                                    <td class="fw-bold py-3 text-start ps-4 text-dark">{{ $pkg->name }}</td>
                                    <td class="py-3">
                                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-1 rounded-pill fw-bold">
                                            @if($pkg->type == 'gym') صالة @elseif($pkg->type == 'sessions') حصص @else صالة + حصص @endif
                                        </span>
                                    </td>
                                    <td class="py-3 fw-semibold text-success">{{ $pkg->price }} ج.م</td>
                                    <td class="py-3 text-muted">{{ $pkg->duration_days }} يوم</td>
                                    <td class="py-3 text-muted">{{ $pkg->sessions_count ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">لا توجد باقات مسجلة حتى الآن.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection