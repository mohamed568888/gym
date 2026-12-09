<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية توجيه للداشبورد أو تسجيل الدخول
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// لوحة التحكم الرئيسية (محمية ومؤكدة)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// مسارات الملف الشخصي
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// مسارات نظام الجيم الأساسية (لجميع المستخدمين)
Route::middleware(['auth'])->group(function () {
    Route::resource('members', MemberController::class);
    Route::resource('packages', PackageController::class);
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');

    // المخزن POS
    Route::get('/products', [PosController::class, 'productsIndex'])->name('products.index');
    Route::post('/products', [PosController::class, 'storeProduct'])->name('products.store');
    Route::get('/pos', [PosController::class, 'posIndex'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
});

// 🔒 مسارات المدير فقط (Admin Only): الخزينة وإدارة المستخدمين
Route::middleware(['auth'])->group(function () {
    
    // حماية داخلية للتأكد أن المستخدم الحالي هو Admin
    Route::group(['middleware' => function ($request, $next) {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'عذراً، هذه الصفحة مخصصة للمدير فقط ولا تمتلك صلاحية للوصول إليها.');
        }
        return $next($request);
    }], function () {
        
        // الخزينة والماليات
        Route::get('/finance', [PosController::class, 'transactionsIndex'])->name('finance.index');
        Route::post('/finance/expense', [PosController::class, 'storeExpense'])->name('finance.expense.store');
        
        // إدارة المستخدمين والصلاحيات
        Route::resource('users', UserController::class);
    });

});

// مسارات المصادقة الافتراضية
require __DIR__ . '/auth.php';