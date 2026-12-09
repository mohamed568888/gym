@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 800px;">
    <!-- زر الرجوع للداشبورد -->
    <div class="mb-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted fw-semibold small d-inline-flex align-items-center gap-1">
            ← الرجوع للوحة التحكم الرئيسية
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white text-center">
                <div class="card-header bg-white py-4 px-4 border-bottom">
                    <h4 class="fw-bold m-0 text-dark">🖥️ بوابة دخول الجيم - فحص الباركود</h4>
                    <p class="text-muted small m-0 mt-1">قم بمسح الباركود بجهاز الاسكانر أو اكتب الكود يدوياً ثم اضغط Enter</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div id="alert-container" class="mb-3"></div>

                    <form id="checkin-form">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="text" id="barcode-input" name="barcode"
                                class="form-control form-control-lg text-center rounded-pill px-4" placeholder="أدخل كود الباركود هنا..."
                                autofocus required style="background-color: #f8f9fa;">
                            <button class="btn btn-dark px-4 rounded-pill fw-bold ms-2" type="submit">تحقق وتسجيل</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- عرض تفاصيل العضو بعد الدخول الناجح -->
            <div id="member-info-card" class="card border-0 shadow-sm mt-4 rounded-4 d-none bg-white overflow-hidden border-start border-success border-4">
                <div class="card-body p-4 text-center">
                    <h3 id="res-name" class="text-success fw-bold mb-3"></h3>
                    <ul class="list-group list-group-flush text-start rounded-3 bg-light p-3 mb-3">
                        <li class="list-group-item bg-transparent d-flex justify-content-between py-2">
                            <span class="fw-semibold text-muted">الباقة المشترك فيها:</span>
                            <span id="res-package" class="text-dark fw-bold"></span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between py-2">
                            <span class="fw-semibold text-muted">تاريخ بداية الاشتراك:</span>
                            <span id="res-start" class="text-dark"></span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between py-2">
                            <span class="fw-semibold text-muted">تاريخ نهاية الاشتراك:</span>
                            <span id="res-end" class="text-danger fw-bold"></span>
                        </li>
                    </ul>
                    <div>
                        <span class="badge bg-success bg-opacity-10 text-success fs-6 px-4 py-2 rounded-pill fw-bold">تم تسجيل الحضور بنجاح ✅</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- كود سكريبت AJAX للتحقق الفوري بدون إعادة تحميل الصفحة -->
<script>
    document.getElementById('checkin-form').addEventListener('submit', function(e) {
        e.preventDefault();
        let barcode = document.getElementById('barcode-input').value;
        let alertContainer = document.getElementById('alert-container');
        let memberCard = document.getElementById('member-info-card');

        // إعادة ضبط الحقول
        alertContainer.innerHTML = '';
        memberCard.classList.add('d-none');

        fetch("{{ route('attendance.checkin') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    barcode: barcode
                })
            })
            .then(async response => {
                let data = await response.json();
                if (!response.ok) {
                    throw new Error(data.message || 'حدث خطأ ما في الاتصال');
                }
                return data;
            })
            .then(data => {
                document.getElementById('barcode-input').value = ''; // تفريغ الحقل للقراءة التالية
                if (data.status === 'success') {
                    alertContainer.innerHTML = `<div class="alert alert-success rounded-4">${data.message}</div>`;
                    document.getElementById('res-name').innerText = data.member.name;
                    document.getElementById('res-package').innerText = data.package;
                    document.getElementById('res-start').innerText = data.start_date;
                    document.getElementById('res-end').innerText = data.end_date;
                    memberCard.classList.remove('d-none');
                } else {
                    alertContainer.innerHTML = `<div class="alert alert-danger rounded-4">${data.message}</div>`;
                    memberCard.classList.add('d-none');
                }
            })
            .catch(error => {
                alertContainer.innerHTML = `<div class="alert alert-danger rounded-4">${error.message}</div>`;
                console.error('Error:', error);
            });
    });
</script>
@endsection