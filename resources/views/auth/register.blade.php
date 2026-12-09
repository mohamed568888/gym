@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 700px;">
    <!-- زر الرجوع -->
    <div class="mb-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted fw-semibold small d-inline-flex align-items-center gap-1">
            ← الرجوع للوحة التحكم
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="card-header bg-white py-4 px-4 border-bottom">
            <h4 class="fw-bold m-0 text-dark">👤 تسجيل حساب مسؤل أو مستخدم جديد</h4>
            <p class="text-muted small m-0 mt-1">إنشاء حساب جديد وتحديد صلاحياته في النظام.</p>
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- الاسم -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">اسم المستخدم</label>
                    <input id="name" type="text" class="form-control rounded-pill px-3 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="أدخل الاسم بالكامل">
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- البريد الإلكتروني -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">البريد الإلكتروني</label>
                    <input id="email" type="email" class="form-control rounded-pill px-3 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- كلمة المرور -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">كلمة المرور</label>
                    <input id="password" type="password" class="form-control rounded-pill px-3 @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="••••••••">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- تأكيد كلمة المرور -->
                <div class="mb-3">
                    <label for="password-confirm" class="form-label fw-semibold">تأكيد كلمة المرور</label>
                    <input id="password-confirm" type="password" class="form-control rounded-pill px-3" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                </div>

                <!-- اختيار الصلاحية (أدمن أو كاشير) -->
                <div class="mb-4">
                    <label for="role" class="form-label fw-semibold">صلاحية المستخدم في النظام</label>
                    <select id="role" name="role" class="form-control rounded-pill px-3 @error('role') is-invalid @enderror" required>
                        <option value="">-- اختر الصلاحية المناسبة --</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>مدير (Admin -صلاحيات كاملة)</option>
                        <option value="cashier" {{ old('role') == 'cashier' ? 'selected' : '' }}>كاشير / مساعد </option>
                    </select>
                    @error('role')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- زر التسجيل -->
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('login') }}" class="text-decoration-none text-muted small">لديك حساب بالفعل؟ تسجيل دخول</a>
                    <button type="submit" class="btn btn-dark px-5 py-2 rounded-pill fw-bold shadow-sm">
                        تسجيل الحساب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection