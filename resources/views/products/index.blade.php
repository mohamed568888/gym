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
            <h3 class="fw-bold m-0 text-dark">🥤 مخزن المنتجات والبوفيه</h3>
            <p class="text-muted small m-0">إضافة ومتابعة مخزون المكملات الغذائية والمشروبات.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-4">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <!-- نموذج إضافة منتج -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold m-0 text-dark">➕ إضافة منتج جديد</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اسم المنتج</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3" required placeholder="مثال: مياه معدنية، واي بروتين">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">سعر البيع (ج.م)</label>
                            <input type="number" step="0.01" name="price" class="form-control rounded-pill px-3" required placeholder="0.00">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">الكمية في المخزن</label>
                            <input type="number" name="stock" class="form-control rounded-pill px-3" required placeholder="0">
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-pill fw-bold py-2">حفظ المنتج</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- جدول المنتجات -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold m-0 text-dark">📋 محتويات المخزن الحالية</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="py-3 text-start ps-4">اسم المنتج</th>
                                <th class="py-3">السعر</th>
                                <th class="py-3">الكمية المتاحة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td class="fw-bold py-3 text-start ps-4 text-dark">{{ $product->name }}</td>
                                    <td class="py-3 fw-semibold text-success">{{ $product->price }} ج.م</td>
                                    <td class="py-3">
                                        <span class="badge bg-{{ $product->stock > 5 ? 'success' : 'danger' }} bg-opacity-10 text-{{ $product->stock > 5 ? 'success' : 'danger' }} px-3 py-1 rounded-pill fw-bold">
                                            {{ $product->stock }} وحدة
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-5">لا توجد منتجات مضافة للمخزن حالياً.</td>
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