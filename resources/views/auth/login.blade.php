@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 600px;">


    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="card-header bg-white py-4 px-4 border-bottom">
            <h4 class="fw-bold m-0 text-dark">🔐 تسجيل الدخول إلى النظام</h4>
            <p class="text-muted small m-0 mt-1">أدخل بيانات الحساب الخاص بك للمتابعة.</p>
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- البريد الإلكتروني -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">البريد الإلكتروني</label>
                    <input id="email" type="email" class="form-control rounded-pill px-3 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@example.com">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- كلمة المرور -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">كلمة المرور</label>
                    <input id="password" type="password" class="form-control rounded-pill px-3 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- تذكرني -->
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted small" for="remember">
                            تذكرني على هذا الجهاز
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a class="text-decoration-none small text-primary fw-semibold" href="{{ route('password.request') }}">
                            نسيت كلمة المرور؟
                        </a>
                    @endif
                </div>

                <!-- زر الدخول -->
                <div class="d-flex justify-content-between align-items-center">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-decoration-none text-muted small">إنشاء حساب جديد؟</a>
                    @else
                        <span></span>
                    @endif
                    <button type="submit" class="btn btn-dark px-5 py-2 rounded-pill fw-bold shadow-sm">
                        تسجيل الدخول
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection