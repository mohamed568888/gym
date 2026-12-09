@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 700px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="fw-bold m-0 text-dark">✏️ تعديل بيانات المستخدم: {{ $user->name }}</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">اسم المستخدم</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">كلمة المرور الجديدة (اختياري)</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="اتركه فارغاً إذا لمغن ترغب بتغييرها">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">دور المستخدم (الصلاحية)</label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>مدير (Admin)</option>
                        <option value="cashier" {{ $user->role == 'cashier' ? 'selected' : '' }}>كاشير / مسؤول</option>
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('users.index') }}" class="btn btn-light px-4 rounded-pill border">الرجوع</a>
                    <button type="submit" class="btn btn-dark px-4 rounded-pill fw-bold">تحديث البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection