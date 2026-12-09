<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // عرض قائمة المستخدمين
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    // صفحة إنشاء مستخدم جديد
    public function create()
    {
        return view('users.create');
    }

    // حفظ المستخدم الجديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'تم إضافة المستخدم بنجاح!');
    }

    // تعديل مستخدم
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // تحديث صلاحيات وبيانات المستخدم
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'تم تحديث بيانات وصلاحيات المستخدم بنجاح!');
    }

    // حذف مستخدم
    public function destroy(User $user)
    {
        // 1. منع حذف المستخدم لنفسه وهو مسجل دخول
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'عذراً، لا يمكنك حذف حسابك الشخصي!');
        }

        // 2. تحديث المبيعات الخاصة به لتصبح NULL (لتجنب خطأ قاعدة البيانات)
        \App\Models\Sale::where('user_id', $user->id)->update(['user_id' => null]);

        // 3. حذف المستخدم بأمان تام
        $user->delete();

        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح وتحويل عملياته إلى حساب محذوف!');
    }
}
