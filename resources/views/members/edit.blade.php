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
            <h4 class="fw-bold m-0 text-dark">✏️ تعديل بيانات العضو: <span class="text-primary">{{ $member->name }}</span></h4>
        </div>
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('members.update', $member->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">اسم العضو بالكامل</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">رقم الهاتف</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">كود الباركود</label>
                    <input type="text" name="barcode" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode', $member->barcode) }}" required>
                    @error('barcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- خيار تجديد أو اختيار باقة جديدة -->
                <div class="mb-4 p-4 border rounded-4 bg-light">
                    <label class="form-label fw-bold text-success mb-2">🔄 تجديد الاشتراك أو تغيير الباقة (اختياري)</label>
                    <select name="package_id" class="form-control">
                        <option value="">-- اتركه فارغاً لو لا تريد تجديد الاشتراك حالياً --</option>
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ $pkg->price }} ج.م - {{ $pkg->duration_days }} يوم)</option>
                        @endforeach
                    </select>
                    @if(isset($activeSubscription) && $activeSubscription->package)
                        <div class="small text-muted mt-2">الباقة الحالية النشطة: <strong class="text-dark">{{ $activeSubscription->package->name }}</strong> (تنتهي في: {{ $activeSubscription->end_date }})</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">حالة العضو</label>
                    <select name="status" class="form-control" required>
                        <option value="Active" {{ $member->status == 'Active' ? 'selected' : '' }}>نشط</option>
                        <option value="Inactive" {{ $member->status == 'Inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">ملاحظات صحية أو إصابات</label>
                    <textarea name="health_notes" class="form-control" rows="2">{{ old('health_notes', $member->health_notes) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">رقم الطوارئ</label>
                    <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact', $member->emergency_contact) }}">
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('members.index') }}" class="btn btn-light px-4 rounded-pill border fw-semibold">إلغاء</a>
                    <button type="submit" class="btn btn-dark px-5 rounded-pill fw-bold">حفظ التعديلات وتجديد الاشتراك</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection