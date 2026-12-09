@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 700px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="fw-bold m-0 text-dark">➕ إضافة مسؤل أو مستخدم جديد</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">اسم المستخدم</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">كلمة المرور</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">دور المستخدم (الصلاحية)</label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="">-- اختر الصلاحية --</option>
                        <option value="admin">مدير (Admin - صلاحيات كاملة والخزينة)</option>
                        <option value="cashier">كاشير (مبيعات وحضور وأعضاء فقط)</option>
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('users.index') }}" class="btn btn-light px-4 rounded-pill border">الرجوع</a>
                    <button type="submit" class="btn btn-dark px-4 rounded-pill fw-bold">حفظ المستخدم</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection