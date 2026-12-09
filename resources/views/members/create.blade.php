@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 800px;">
    <!-- زر الرجوع -->
    <div class="mb-4">
        <a href="{{ route('members.index') }}" class="text-decoration-none text-muted fw-semibold small d-inline-flex align-items-center gap-1">
            ← الرجوع لقائمة الأعضاء
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-4 px-4 border-bottom">
            <h4 class="fw-bold m-0 text-dark">➕ تسجيل عضو جديد وتفعيل الاشتراك</h4>
        </div>
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('members.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">اسم العضو بالكامل</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="أدخل اسم العضو الثلاثي" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">رقم الهاتف (للتواصل)</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="01xxxxxxxxx" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">كود الباركود (اختياري)</label>
                    <input type="text" name="barcode" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode') }}" placeholder="اتركه فارغاً للتوليد التلقائي">
                    @error('barcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">اختر الباقة</label>
                    <select name="package_id" class="form-control @error('package_id') is-invalid @enderror" required>
                        <option value="">-- اختر الباقة المناسبة --</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->id }}">{{ $package->name }} ({{ $package->price }} ج.م - {{ $package->duration_days }} يوم)</option>
                        @endforeach
                    </select>
                    @error('package_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">ملاحظات صحية أو إصابات (اختياري)</label>
                    <textarea name="health_notes" class="form-control" rows="2" placeholder="أي أمراض مزمنة أو إصابات سابقة...">{{ old('health_notes') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">رقم الطوارئ (اختياري)</label>
                    <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact') }}" placeholder="رقم شخص مقرب للطوارئ">
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('members.index') }}" class="btn btn-light px-4 rounded-pill border fw-semibold">إلغاء</a>
                    <button type="submit" class="btn btn-dark px-5 rounded-pill fw-bold">حفظ وتسجيل العضو</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection