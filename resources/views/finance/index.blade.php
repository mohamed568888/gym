@extends('layouts.app')

@section('content')
    <div class="container py-4" style="max-width: 1200px;">
        <!-- زر الرجوع للداشبورد -->
        <div class="mb-3">
            <a href="{{ route('dashboard') }}"
                class="text-decoration-none text-muted fw-semibold small d-inline-flex align-items-center gap-1">
                ← الرجوع للوحة التحكم الرئيسية
            </a>
        </div>

        <!-- عنوان الصفحة وشريط فلترة الشهور -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h3 class="fw-bold m-0 text-dark">خزينة الجيم والتقارير المالية 📊💰</h3>
                <p class="text-muted small m-0">متابعة الإيرادات، المصروفات، والتقارير الشهرية والسنوية.</p>
            </div>

            <!-- نموذج فلترة الشهور -->
            <form action="{{ route('finance.index') }}" method="GET"
                class="d-flex align-items-center gap-2 bg-white p-2 rounded-pill shadow-sm border px-3">
                <label class="fw-bold small text-muted m-0">فلترة بالشهر:</label>
                <input type="month" name="month" value="{{ $selectedMonth }}"
                    class="form-control form-control-sm border-0 bg-light rounded-pill px-2" onchange="this.form.submit()">
                @if (request('month'))
                    <a href="{{ route('finance.index') }}"
                        class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0">إلغاء</a>
                @endif
            </form>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-4">{{ session('success') }}</div>
        @endif

        <!-- بطاقات التقارير (اليومي، الشهري، والدخل المتوقع) في صف واحد متناسق -->
        <div class="row text-center mb-4 g-3">
            <div class="col-md-3 col-sm-6">
                <div
                    class="card border-0 shadow-sm bg-white py-3 px-3 rounded-4 h-100 border-start border-success border-4">
                    <div class="card-body p-0">
                        <span class="text-muted small fw-semibold">دخل اليوم</span>
                        <h3 class="fw-bold text-success mt-2 mb-0">{{ number_format($todayIncome, 2) }} <span
                                class="fs-6 text-muted">ج.م</span></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm bg-white py-3 px-3 rounded-4 h-100 border-start border-danger border-4">
                    <div class="card-body p-0">
                        <span class="text-muted small fw-semibold">مصروفات اليوم</span>
                        <h3 class="fw-bold text-danger mt-2 mb-0">{{ number_format($todayExpense, 2) }} <span
                                class="fs-6 text-muted">ج.م</span></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div
                    class="card border-0 shadow-sm bg-white py-3 px-3 rounded-4 h-100 border-start border-primary border-4">
                    <div class="card-body p-0">
                        <span class="text-muted small fw-semibold">نتائج الشهر ({{ $selectedMonth }})</span>
                        <h3 class="fw-bold text-primary mt-2 mb-0">{{ number_format($monthNet, 2) }} <span
                                class="fs-6 text-muted">ج.م</span></h3>
                        <div class="text-muted mt-1" style="font-size: 11px;">إيراد: {{ $monthIncome }} | مصروف:
                            {{ $monthExpense }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm bg-white py-3 px-3 rounded-4 h-100 border-start border-info border-4">
                    <div class="card-body p-0">
                        <span class="text-muted small fw-semibold">الدخل المتوقع (شهري / سنوي)</span>
                        <h4 class="fw-bold text-info mt-2 mb-0">{{ number_format($expectedMonthlyIncome, 2) }} <span
                                class="fs-6 text-muted">ج.م</span></h4>
                        <div class="text-muted mt-1" style="font-size: 11px;">سنوي:
                            {{ number_format($expectedYearlyIncome, 2) }} ج.م</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- نموذج تسجيل مصروف جديد -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h5 class="fw-bold m-0 text-danger">💸 تسجيل مصروف جديد</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('finance.expense.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">بيان المصروف (السبب)</label>
                                <input type="text" name="title" class="form-control rounded-pill px-3" required
                                    placeholder="مثال: فاتورة كهرباء، صيانة جهاز">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">المبلغ (ج.م)</label>
                                <input type="number" step="0.01" name="amount" class="form-control rounded-pill px-3"
                                    required placeholder="0.00">
                            </div>
                            <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold py-2 shadow-sm">تسجيل
                                المصروف وخصمه</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- جدول الحركات المالية -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <div
                        class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold m-0 text-dark">📋 سجل الحركات المالية (شهر: {{ $selectedMonth }})</h5>
                        <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">عدد الحركات:
                            {{ $transactions->total() }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="bg-light text-muted small">
                                <tr>
                                    <th class="py-3 text-start ps-4">#</th>
                                    <th class="py-3 text-start">بيان الحركة</th>
                                    <th class="py-3">المبلغ</th>
                                    <th class="py-3">النوع</th>
                                    <th class="py-3">التاريخ والوقت</th>
                                    <th class="py-3">المسؤول</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $tx)
                                    <tr>
                                        <td class="py-3 text-start ps-4 text-muted">{{ $tx->id }}</td>
                                        <td class="fw-bold py-3 text-start text-dark">{{ $tx->title }}</td>
                                        <td
                                            class="py-3 fw-semibold {{ $tx->type == 'income' ? 'text-success' : 'text-danger' }}">
                                            {{ $tx->type == 'income' ? '+' : '-' }} {{ number_format($tx->amount, 2) }}
                                            ج.م
                                        </td>
                                        <td class="py-3">
                                            <span
                                                class="badge bg-{{ $tx->type == 'income' ? 'success' : 'danger' }} bg-opacity-10 text-{{ $tx->type == 'income' ? 'success' : 'danger' }} px-3 py-1 rounded-pill fw-bold">
                                                {{ $tx->type == 'income' ? 'إيراد (دخل)' : 'مصروف (خروج)' }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-muted small">{{ $tx->created_at->format('Y-m-d h:i A') }}</td>
                                        <td class="py-3">
                                            <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill">
                                                {{ $tx->user->name ?? 'حساب محذوف' }} </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">لا توجد حركات مالية مسجلة في
                                            هذا الشهر.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $transactions->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
