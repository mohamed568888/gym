<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller {
    // عرض صفحة ماسح الباركود / إدخال الكود
    public function index() {
        return view('attendance.index');
    }

    // التحقق من الباركود وتسجيل الحضور
  public function checkIn(Request $request) {
        $request->validate([
            'barcode' => 'required|string',
        ]);

        $member = Member::with(['subscriptions.package'])->where('barcode', $request->barcode)->first();

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'عذراً، هذا الكود غير مسجل في النظام!'
            ], 404);
        }

        // التحقق من وجود اشتراك نشط وساري
        $activeSubscription = $member->subscriptions()
            ->with('package')
            ->where('status', 'Active')
            ->whereDate('end_date', '>=', now())
            ->first();

        if (!$activeSubscription) {
            return response()->json([
                'status' => 'error',
                'message' => 'اشتراك العضو (' . $member->name . ') منتهي أو غير نشط!'
            ], 400);
        }

        // تسجيل الحضور في جدول attendances
        Attendance::create([
            'member_id' => $member->id,
            'check_in_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم تسجيل الدخول بنجاح! أهلاً بك، ' . $member->name,
            'member' => $member,
            'package' => $activeSubscription->package->name ?? 'صالة',
            'start_date' => $activeSubscription->start_date,
            'end_date' => $activeSubscription->end_date,
        ]);
    }
}