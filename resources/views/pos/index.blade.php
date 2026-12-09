@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 1200px;">
    <!-- زر الرجوع للداشبورد -->
    <div class="mb-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted fw-semibold small d-inline-flex align-items-center gap-1">
            ← الرجوع للوحة التحكم الرئيسية
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0 text-dark">نقطة البيع الكاشير (POS) 🛒</h3>
            <p class="text-muted small m-0">إدارة مبيعات البوفيه والمكملات الغذائية وتسجيل الفواتير لحظياً.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- قائمة المنتجات المتاحة -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold m-0 text-dark">🥤 المنتجات والمكملات المتاحة</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        @forelse($products as $product)
                            <div class="col-md-4 col-sm-6">
                                <div class="card h-100 border shadow-sm text-center p-3 product-card rounded-4" style="cursor: pointer; transition: all 0.2s ease;" 
                                     onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, {{ $product->stock }})">
                                    <div class="card-body p-0">
                                        <h6 class="fw-bold text-dark mb-2">{{ $product->name }}</h6>
                                        <div class="text-success fw-bold mb-2">{{ $product->price }} ج.م</div>
                                        <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill small">المخزن: {{ $product->stock }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted py-5">لا توجد منتجات متاحة للبيع حالياً.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- سلة المشتريات وفاتورة الدفع -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden sticky-top" style="top: 20px;">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold m-0 text-dark">🛒 سلة المشتريات الحالية</h5>
                </div>
                <div class="card-body p-4">
                    <div id="cart-alert"></div>
                    
                    <ul class="list-group list-group-flush mb-4 rounded-3 bg-light p-2" id="cart-items-list" style="max-height: 300px; overflow-y: auto;">
                        <li class="list-group-item bg-transparent text-center text-muted py-4">السلة فارغة</li>
                    </ul>

                    <div class="d-flex justify-content-between align-items-center fw-bold fs-5 mb-4 px-2">
                        <span class="text-secondary">الإجمالي الكلي:</span>
                        <span id="cart-total" class="text-dark">0.00 ج.م</span>
                    </div>

                    <button class="btn btn-dark w-100 py-3 rounded-pill fw-bold shadow-sm" onclick="checkout()" id="checkout-btn" disabled>إتمام البيع ودفع الفاتورة</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- سكريبت إدارة سلة المشتريات والـ POS -->
<script>
    let cart = [];

    function addToCart(id, name, price, stock) {
        let existingItem = cart.find(item => item.product_id === id);
        
        if (existingItem) {
            if (existingItem.quantity < stock) {
                existingItem.quantity++;
            } else {
                alert('عذراً، الكمية المطلوبة غير متوفرة بالكامل في المخزن!');
                return;
            }
        } else {
            cart.push({
                product_id: id,
                name: name,
                price: price,
                quantity: 1,
                stock: stock
            });
        }
        updateCartUI();
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        updateCartUI();
    }

    function updateCartUI() {
        let listContainer = document.getElementById('cart-items-list');
        let totalElement = document.getElementById('cart-total');
        let checkoutBtn = document.getElementById('checkout-btn');
        
        listContainer.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            listContainer.innerHTML = '<li class="list-group-item bg-transparent text-center text-muted py-4">السلة فارغة</li>';
            totalElement.innerText = '0.00 ج.م';
            checkoutBtn.disabled = true;
            return;
        }

        cart.forEach((item, index) => {
            let subtotal = item.price * item.quantity;
            total += subtotal;

            listContainer.innerHTML += `
                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div class="text-start">
                        <h6 class="my-0 fw-bold text-dark">${item.name}</h6>
                        <small class="text-muted">${item.price} ج.م × ${item.quantity}</small>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-primary fw-bold">${subtotal} ج.م</span>
                        <button class="btn btn-sm btn-outline-danger rounded-circle p-1 lh-1" style="width: 24px; height: 24px;" onclick="removeFromCart(${index})">&times;</button>
                    </div>
                </li>
            `;
        });

        totalElement.innerText = total.toFixed(2) + ' ج.م';
        checkoutBtn.disabled = false;
    }

    function checkout() {
        if (cart.length === 0) return;

        let alertContainer = document.getElementById('cart-alert');

        fetch("{{ route('pos.checkout') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ items: cart })
        })
        .then(async response => {
            let data = await response.json();
            if (!response.ok) throw new Error(data.message || 'حدث خطأ ما');
            return data;
        })
        .then(data => {
            alertContainer.innerHTML = `<div class="alert alert-success rounded-4">${data.message}</div>`;
            cart = [];
            updateCartUI();
            setTimeout(() => { location.reload(); }, 1500); // تحديث الصفحة لتحديث المخزن
        })
        .catch(error => {
            alertContainer.innerHTML = `<div class="alert alert-danger rounded-4">${error.message}</div>`;
        });
    }
</script>

<style>
    .product-card {
        background: #ffffff;
        transition: all 0.2s ease;
    }
    .product-card:hover {
        transform: translateY(-4px);
        border-color: #0d6efd !important;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05) !important;
    }
</style>
@endsection