@extends('layouts.app')

@section('content')
@php
    $activeMembersCount = \App\Models\Member::where('status', 'Active')->count();
    $todayAttendanceCount = \App\Models\Attendance::whereDate('check_in_at', today())->count();
    $activeSubscriptionsCount = \App\Models\MemberSubscription::where('status', 'Active')->count();
    $expiredSubscriptionsCount = \App\Models\MemberSubscription::where('status', '!=', 'Active')
        ->orWhereDate('end_date', '<', today())
        ->count();
    $latestMembers = \App\Models\Member::latest()->take(5)->get();
@endphp

<div dir="rtl" class="gym-pro-dashboard">
    <style>
        .gym-pro-dashboard {
            background-color: #f3f5f8;
            min-height: 100vh;
            padding: 18px 22px 30px;
            font-family: 'Cairo', 'Tajawal', sans-serif;
        }

        /* القائمة الجانبية اليمنى بالكامل كخلفية */
        .gym-side-card {
            position: relative;
            border-radius: 18px;
            min-height: calc(100vh - 45px);
            background-color: #12151c;
            background-image: linear-gradient(
                180deg,
                rgba(15, 18, 25, 0.88) 0%,
                rgba(15, 18, 25, 0.78) 45%,
                rgba(15, 18, 25, 0.35) 78%,
                rgba(15, 18, 25, 0.15) 100%
            ), url("{{ asset('images/gym/2.jpeg') }}");
            background-size: cover;
            background-position: center bottom;
            background-repeat: no-repeat;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .gym-brand-header {
            background: linear-gradient(135deg, rgba(214, 18, 45, 0.95) 0%, rgba(143, 7, 25, 0.92) 100%);
            color: #ffffff;
            padding: 20px 14px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .gym-side-nav {
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .gym-side-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #f1f5f9;
            font-weight: 700;
            font-size: 0.96rem;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.2s ease;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);
        }

        .gym-side-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            transform: translateX(-3px);
        }

        .gym-side-link.active {
            background: linear-gradient(90deg, rgba(200, 16, 46, 0.95) 0%, rgba(200, 16, 46, 0.75) 100%);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(200, 16, 46, 0.4);
        }

        /* البانر العلوي */
        .gym-top-banner {
            position: relative;
            border-radius: 18px;
            min-height: 155px;
            padding: 24px 28px;
            color: #ffffff;
            background: #14171c url("{{ asset('images/gym/hero-banner.jpg') }}") left center/cover no-repeat;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .gym-top-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(270deg, rgba(16, 19, 24, 0.92) 0%, rgba(16, 19, 24, 0.75) 55%, rgba(16, 19, 24, 0.45) 100%);
            z-index: 1;
        }

        .gym-top-banner > * {
            position: relative;
            z-index: 2;
        }

        .gym-date-pill {
            background: #ffffff;
            color: #1e293b;
            font-weight: 800;
            font-size: 0.9rem;
            padding: 8px 14px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14);
        }

        /* كروت الإحصائيات */
        .gym-kpi-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 18px;
            border: 1px solid #e9edf2;
            box-shadow: 0 5px 16px rgba(15, 23, 42, 0.04);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .gym-kpi-val {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
            margin-top: 8px;
        }

        .gym-kpi-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        /* شريط الوصول السريع */
        .gym-quick-bar {
            background: #ffffff;
            border-radius: 16px;
            padding: 15px 18px;
            border: 1px solid #e9edf2;
            box-shadow: 0 5px 16px rgba(15, 23, 42, 0.04);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .gym-quick-thumb {
            width: 145px;
            height: 85px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        .gym-btn-red {
            background: #c8102e;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 700;
            font-size: 0.86rem;
            text-decoration: none;
        }

        .gym-btn-red:hover {
            background: #a30b24;
            color: #ffffff;
        }

        .gym-btn-outline {
            background: #f8fafc;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 8px 14px;
            font-weight: 700;
            font-size: 0.86rem;
            text-decoration: none;
        }

        .gym-btn-outline:hover {
            background: #eef2f6;
            color: #0f172a;
        }

        /* جدول آخر الأعضاء */
        .gym-members-box {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e9edf2;
            box-shadow: 0 5px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .gym-members-box thead th {
            background: #f1f5f9;
            color: #334155;
            font-weight: 700;
            border: none;
            padding: 12px 16px;
            font-size: 0.88rem;
        }

        .gym-members-box tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            font-size: 0.9rem;
        }
    </style>

    <div class="row g-4 align-items-stretch">
        <!-- القائمة الجانبية اليمنى (صورة كاملة كخلفية والكلام فوقها) -->
        <div class="col-lg-3 col-md-4">
            <div class="gym-side-card h-100">
                <div class="gym-brand-header">
                    <div class="fw-bolder fs-4">🏋️‍♂️ GYM</div>
                    <div class="small opacity-75">MANAGEMENT SYSTEM</div>
                </div>

                <nav class="gym-side-nav">
                    <a href="{{ url('/dashboard') }}" class="gym-side-link active">
                        <span>🏠</span>
                        <span>الرئيسية</span>
                    </a>
                    <a href="{{ route('members.index') }}" class="gym-side-link">
                        <span>👥</span>
                        <span>الأعضاء</span>
                    </a>
                    <a href="{{ route('attendance.index') }}" class="gym-side-link">
                        <span>🗓️</span>
                        <span>الاشتراكات والحضور</span>
                    </a>
                    <a href="{{ route('pos.index') }}" class="gym-side-link">
                        <span>🛒</span>
                        <span>نقطة البيع POS</span>
                    </a>
                    <a href="{{ route('products.index') }}" class="gym-side-link">
                        <span>📦</span>
                        <span>المخزن والباقات</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- المحتوى الرئيسي -->
        <div class="col-lg-9 col-md-8">
            <!-- البانر العلوي -->
            <div class="gym-top-banner">
                <div>
                    <h2 class="fw-bold mb-1">🚀 مرحباً بك في لوحة القيادة</h2>
                    <p class="mb-0 text-light opacity-75">نظرة عامة سريعة على أداء الجيم وإدارة الأعضاء</p>
                </div>
                <div class="gym-date-pill">
                    {{ now()->format('Y-m-d') }} 📅
                </div>
            </div>

            <!-- الكروت الإحصائية الأربعة -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="gym-kpi-card">
                        <div>
                            <div class="text-secondary fw-bold small">الاشتراكات المنتهية</div>
                            <div class="gym-kpi-val text-danger">{{ $expiredSubscriptionsCount }}</div>
                        </div>
                        <div class="gym-kpi-circle bg-danger bg-opacity-10 text-danger">⏱️</div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="gym-kpi-card">
                        <div>
                            <div class="text-secondary fw-bold small">الاشتراكات النشطة</div>
                            <div class="gym-kpi-val text-dark">{{ $activeSubscriptionsCount }}</div>
                        </div>
                        <div class="gym-kpi-circle bg-primary bg-opacity-10 text-primary">👑</div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="gym-kpi-card">
                        <div>
                            <div class="text-secondary fw-bold small">حضور اليوم</div>
                            <div class="gym-kpi-val text-success">{{ $todayAttendanceCount }}</div>
                        </div>
                        <div class="gym-kpi-circle bg-success bg-opacity-10 text-success">✅</div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="gym-kpi-card">
                        <div>
                            <div class="text-secondary fw-bold small">الأعضاء النشطين</div>
                            <div class="gym-kpi-val text-dark">{{ $activeMembersCount }}</div>
                        </div>
                        <div class="gym-kpi-circle bg-info bg-opacity-10 text-info">👥</div>
                    </div>
                </div>
            </div>

            <!-- شريط الوصول السريع -->
            <div class="gym-quick-bar">
                <div class="flex-grow-1">
                    <div class="fw-bold text-dark mb-2">⚡ الوصول السريع للعمليات</div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('members.create') }}" class="gym-btn-red">+ تسجيل عضو جديد</a>
                        <a href="{{ route('attendance.index') }}" class="gym-btn-outline">إدارة الحضور</a>
                        <a href="{{ route('pos.index') }}" class="gym-btn-outline">نقطة البيع POS</a>
                        <a href="{{ route('products.index') }}" class="gym-btn-outline">المخزن</a>
                        <a href="{{ route('members.index') }}" class="gym-btn-outline">إدارة الأعضاء</a>
                    </div>
                </div>

                <img src="{{ asset('images/gym/1.jpeg') }}"
                     alt="Quick Athlete"
                     class="gym-quick-thumb"
                     onerror="this.style.display='none'">
            </div>

            <!-- جدول آخر الأعضاء المنضمين -->
            <div class="gym-members-box">
                <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold m-0 text-dark">🔥 آخر الأعضاء المنضمين</h6>
                    <a href="{{ route('members.index') }}" class="text-decoration-none small fw-bold text-danger">عرض الكل ←</a>
                </div>
                <div class="table-responsive">
                    <table class="table text-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-start">اسم العضو</th>
                                <th>رقم الهاتف</th>
                                <th>الباركود</th>
                                <th>الحالة</th>
                                <th>تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestMembers as $member)
                                <tr>
                                    <td class="fw-bold text-start">{{ $member->name }}</td>
                                    <td class="text-muted">{{ $member->phone }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-1 rounded-3">
                                            {{ $member->barcode }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($member->status == 'Active')
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill">● نشط</span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-1 rounded-pill">● منتهي</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $member->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">لا توجد سجلات حديثة حتى الآن.</td>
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