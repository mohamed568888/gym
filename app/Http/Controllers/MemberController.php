<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Package;
use App\Models\MemberSubscription;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    // عرض قائمة الأعضاء
    public function index(Request $request)
    {
        $query = Member::with('subscriptions.package')->latest();

        // لو تم إدخال كلمة بحث (بالاسم أو الباركود)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('barcode', 'LIKE', '%' . $search . '%');
            });
        }

        $members = $query->paginate(10)->appends(['search' => $request->input('search')]);
        return view('members.index', compact('members'));
    }

    // صفحة إضافة عضو جديد
    public function create()
    {
        $packages = Package::all();
        return view('members.create', compact('packages'));
    }

    // حفظ العضو الجديد وتوليد باركود واشتراكه وتسجيل المبلغ في الخزينة
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:members,phone',
            'package_id' => 'required|exists:packages,id',
            'barcode' => 'nullable|string|unique:members,barcode', // التحقق من عدم تكراره
        ]);

        $package = Package::findOrFail($request->package_id);

        // استخدام الباركود المُدخل يدوياً، أو توليد كود عشوائي لو تُرك فارغاً
        $barcode = $request->filled('barcode') ? trim($request->barcode) : 'GYM-' . strtoupper(Str::random(6));

        $member = Member::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'barcode' => $barcode,
            'health_notes' => $request->health_notes,
            'emergency_contact' => $request->emergency_contact,
            'status' => 'Active',
            'user_id' => auth()->id(),
        ]);

        $startDate = now();
        $endDate = $startDate->copy()->addDays($package->duration_days);

        MemberSubscription::create([
            'member_id' => $member->id,
            'package_id' => $package->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'remaining_sessions' => $package->sessions_count,
            'status' => 'Active',
        ]);

        Transaction::create([
            'title' => 'اشتراك عضو جديد (' . $package->name . ') للعضو: ' . $member->name,
            'amount' => $package->price,
            'type' => 'income',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('members.index')->with('success', 'تم إضافة العضو وتفعيل الاشتراك بنجاح!');
    }

    // عرض صفحة تعديل العضو
    public function edit(Member $member)
    {
        $packages = Package::all();
        $activeSubscription = $member->subscriptions()->where('status', 'Active')->latest()->first();
        return view('members.edit', compact('member', 'packages', 'activeSubscription'));
    }

    // حفظ التعديلات وتجديد الاشتراك ودفع قيمته للخزينة لو اختار باقة جديدة
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:members,phone,' . $member->id,
            'status' => 'required|in:Active,Inactive',
            'package_id' => 'nullable|exists:packages,id',
            'barcode' => 'required|string|unique:members,barcode,' . $member->id, // تحديث الباركود مع استثناء العضو الحالي
        ]);

        // تحديث بيانات العضو الأساسية والباركود
        $member->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'barcode' => trim($request->barcode),
            'health_notes' => $request->health_notes,
            'emergency_contact' => $request->emergency_contact,
            'status' => $request->status,
        ]);

        if ($request->filled('package_id')) {
            $package = Package::find($request->package_id);

            $member->subscriptions()->where('status', 'Active')->update(['status' => 'Expired']);

            $startDate = now();
            $endDate = $startDate->copy()->addDays($package->duration_days);

            MemberSubscription::create([
                'member_id' => $member->id,
                'package_id' => $package->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'remaining_sessions' => $package->sessions_count,
                'status' => 'Active',
            ]);

            Transaction::create([
                'title' => 'تجديد اشتراك باقة (' . $package->name . ') للعضو: ' . $member->name,
                'amount' => $package->price,
                'type' => 'income',
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('members.index')->with('success', 'تم تحديث بيانات العضو والباركود بنجاح!');
    }
    // حذف العضو
    public function destroy(Member $member)
    {
        // حذف الاشتراكات المرتبطة أولاً لو لزم الأمر أو الاعتماد على الـ Cascade
        $member->subscriptions()->delete();
        $member->delete();

        return redirect()->route('members.index')->with('success', 'تم حذف العضو بنجاح!');
    }
}
