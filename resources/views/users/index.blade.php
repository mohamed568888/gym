@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 1100px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0">إدارة المستخدمين والصلاحيات 👥</h3>
            <p class="text-muted small m-0">تحكم في مسؤولي النظام وأدوارهم.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-dark btn-sm px-4 py-2 rounded-pill fw-bold">+ إضافة مستخدم جديد</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-4 shadow-sm border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="text-muted small bg-light">
                    <tr>
                        <th class="py-3 text-start ps-4">#</th>
                        <th class="py-3 text-start">اسم المستخدم</th>
                        <th class="py-3 text-start">البريد الإلكتروني</th>
                        <th class="py-3">الدور / الصلاحية</th>
                        <th class="py-3">تاريخ الإنشاء</th>
                        <th class="py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="py-3 text-start ps-4 text-muted">{{ $user->id }}</td>
                            <td class="fw-bold py-3 text-start text-dark">{{ $user->name }}</td>
                            <td class="py-3 text-start text-muted">{{ $user->email }}</td>
                            <td class="py-3">
                                <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'primary' }} bg-opacity-10 text-{{ $user->role == 'admin' ? 'danger' : 'primary' }} px-3 py-1 rounded-pill fw-bold">
                                    {{ $user->role == 'admin' ? 'مدير (Admin)' : 'كاشير / مسؤول' }}
                                </span>
                            </td>
                            <td class="py-3 text-muted small">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td class="py-3">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-dark px-3 rounded-pill">تعديل</a>
                                    
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill">حذف</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">لا توجد مستخدمين مسجلين حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection