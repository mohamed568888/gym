<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{

    public function posIndex()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('pos.index', compact('products'));
    }

    // إتمام عملية البيع
    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $saleItemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'الكمية غير متاحة في المخزن للمنتج: ' . $product->name
                    ], 400);
                }

                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;

                // خصم الكمية من المخزن
                $product->stock -= $item['quantity'];
                $product->save();

                $saleItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];
            }

            // إنشاء الفاتورة مع تسجيل المسؤول الحالي
            $sale = Sale::create([
                'total_amount' => $totalAmount,
                'user_id' => auth()->id(),
            ]);

            // ربط العناصر بالفاتورة
            foreach ($saleItemsData as $data) {
                $data['sale_id'] = $sale->id;
                SaleItem::create($data);
            }

            // تسجيل الحركة المالية كإيراد في الخزينة مع ربطها بالمستخدم الحالي
            Transaction::create([
                'title' => 'مبيعات بوفيه / POS (فاتورة #' . $sale->id . ')',
                'amount' => $totalAmount,
                'type' => 'income',
                'user_id' => auth()->id(), // <--- تم إضافتها هنا لتظهر اسم الكاشير بدقة
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'تمت عملية البيع بنجاح وتحديث الخزينة والمخزن!',
                'sale_id' => $sale->id
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إتمام العملية: ' . $e->getMessage()
            ], 500);
        }
    }

    // عرض المنتجات وإدارتها
    public function productsIndex()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // حفظ منتج جديد
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($request->all());
        return redirect()->back()->with('success', 'تم إضافة المنتج للمخزن بنجاح!');
    }

   // عرض الخزينة والحركات المالية والتقارير مع فلترة الشهور
    public function transactionsIndex(Request $request) {
        // استقبال الشهر المختار (مثال: "2026-11") أو استخدام الشهر الحالي افتراضياً
        $selectedMonth = $request->input('month', now()->format('Y-m'));

        // استعلام الحركات مع فلترة الشهر لو تم اختياره
        $query = Transaction::latest();

        if ($request->filled('month')) {
            $query->whereYear('created_at', '=', date('Y', strtotime($selectedMonth)))
                  ->whereMonth('created_at', '=', date('m', strtotime($selectedMonth)));
        }

        $transactions = $query->paginate(15)->appends(['month' => $selectedMonth]);

        // الإيرادات والمصروفات العامة (إجمالي السيستم)
        $totalIncome = Transaction::where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;

        // التقرير اليومي (إيرادات ومصروفات اليوم)
        $todayIncome = Transaction::where('type', 'income')->whereDate('created_at', today())->sum('amount');
        $todayExpense = Transaction::where('type', 'expense')->whereDate('created_at', today())->sum('amount');

        // التقرير الشهري (المفلتر أو الشهر الحالي)
        $monthQueryIncome = Transaction::where('type', 'income');
        $monthQueryExpense = Transaction::where('type', 'expense');
        
        if ($request->filled('month')) {
            $monthQueryIncome->whereYear('created_at', date('Y', strtotime($selectedMonth)))->whereMonth('created_at', date('m', strtotime($selectedMonth)));
            $monthQueryExpense->whereYear('created_at', date('Y', strtotime($selectedMonth)))->whereMonth('created_at', date('m', strtotime($selectedMonth)));
        } else {
            $monthQueryIncome->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
            $monthQueryExpense->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        }

        $monthIncome = $monthQueryIncome->sum('amount');
        $monthExpense = $monthQueryExpense->sum('amount');
        $monthNet = $monthIncome - $monthExpense;

        // الدخل المتوقع (من الاشتراكات النشطة)
        $activeSubscriptions = \App\Models\MemberSubscription::with('package')->where('status', 'Active')->get();
        $expectedMonthlyIncome = 0;
        foreach ($activeSubscriptions as $sub) {
            if ($sub->package) {
                $expectedMonthlyIncome += $sub->package->price;
            }
        }
        $expectedYearlyIncome = $expectedMonthlyIncome * 12;

        return view('finance.index', compact(
            'transactions', 
            'totalIncome', 
            'totalExpense', 
            'netBalance', 
            'todayIncome', 
            'todayExpense', 
            'monthIncome', 
            'monthExpense', 
            'monthNet',
            'expectedMonthlyIncome', 
            'expectedYearlyIncome',
            'selectedMonth'
        ));
    }

    // حفظ مصروف جديد في الخزينة
    public function storeExpense(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        Transaction::create([
            'title' => 'مصروف: ' . $request->title,
            'amount' => $request->amount,
            'type' => 'expense', // نوع الحركة مصروف (خصم)
            'user_id' => auth()->id(), // تسجيل من قام بصرف المبلغ
        ]);

        return redirect()->route('finance.index')->with('success', 'تم تسجيل المصروف بنجاح وخصمه من الخزينة!');
    }
}
