@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 1200px;">
    <!-- زر الرجوع للداشبورد -->
    <div class="mb-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted fw-semibold small d-inline-flex align-items-center gap-1">
            ← الرجوع للوحة التحكم الرئيسية
        </a>
    </div>

    <div class="row mb-4 align-items-center justify-content-between g-3">
        <div class="col-md-4">
            <h3 class="fw-bold m-0 text-dark">إدارة أعضاء الجيم 👥</h3>
        </div>

        <!-- نموذج البحث بالاسم أو الباركود -->
        <div class="col-md-5">
            <form action="{{ route('members.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-pill px-3" placeholder="ابحث باسم العضو أو الباركود...">
                <button type="submit" class="btn btn-dark rounded-pill px-4">بحث</button>
                @if(request('search'))
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary rounded-pill px-3">إلغاء</a>
                @endif
            </form>
        </div>

        <div class="col-md-3 text-end">
            <a href="{{ route('members.create') }}" class="btn btn-dark rounded-pill px-4 fw-bold">+ إضافة عضو جديد</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="bg-light text-muted small">
                    <tr>
                        <th class="py-3 text-start ps-4">#</th>
                        <th class="py-3 text-start">اسم العضو</th>
                        <th class="py-3">رقم الهاتف</th>
                        <th class="py-3">الباركود</th>
                        <th class="py-3">الباقة الحالية</th>
                        <th class="py-3">الحالة</th>
                        <th class="py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td class="py-3 text-start ps-4 text-muted">{{ $member->id }}</td>
                            <td class="fw-bold py-3 text-start text-dark">{{ $member->name }}</td>
                            <td class="py-3 text-secondary">{{ $member->phone }}</td>
                            <td class="py-3"><span class="badge bg-light text-dark border px-3 py-1 rounded-pill">{{ $member->barcode }}</span></td>
                            <td class="py-3">
                                @if ($member->subscriptions->isNotEmpty())
                                    <span class="fw-semibold text-dark">{{ $member->subscriptions->first()->package->name ?? 'لا توجد' }}</span>
                                @else
                                    <span class="text-muted small">منتهي</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <span class="badge bg-{{ $member->status == 'Active' ? 'success' : 'secondary' }} bg-opacity-10 text-{{ $member->status == 'Active' ? 'success' : 'secondary' }} px-3 py-1 rounded-pill">
                                    {{ $member->status == 'Active' ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-outline-dark px-3 rounded-pill">تعديل</a>
                                    
                                    <!-- زر فتح نافذة الحذف المنبثقة -->
                                    <button type="button" class="btn btn-sm btn-outline-danger px-3 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $member->id }}">
                                        حذف
                                    </button>
                                </div>

                                <!-- نافذة التأكيد (Modal) -->
                                <div class="modal fade" id="deleteModal{{ $member->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $member->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content text-end rounded-4 border-0 shadow" dir="rtl">
                                            <div class="modal-header bg-danger text-white rounded-top-4">
                                                <h5 class="modal-title fw-bold" id="deleteModalLabel{{ $member->id }}">⚠️ تأكيد حذف العضو</h5>
                                                <button type="button" class="btn-close m-0 btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body py-4">
                                                <p class="mb-2">هل أنت متأكد من رغبتك في حذف العضو: <strong class="text-danger">"{{ $member->name }}"</strong>؟</p>
                                                <ul class="text-muted small mb-0 ps-3 text-start">
                                                    <li>سيتم حذف كافة بياناته وسجلاّته نهائياً من النظام.</li>
                                                    <li>لا يمكن التراجع عن هذا الإجراء بعد تأكيده.</li>
                                                </ul>
                                            </div>
                                            <div class="modal-footer bg-light rounded-bottom-4">
                                                <button type="button" class="btn btn-secondary btn-sm px-4 rounded-pill" data-bs-dismiss="modal">تراجع</button>
                                                <form action="{{ route('members.destroy', $member->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm px-4 rounded-pill fw-bold">نعم، احذف نهائياً</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">لا توجد أعضاء مسجلين مطابقة للبحث حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">
        {{ $members->withQueryString()->links() }}
    </div>
</div>
@endsection