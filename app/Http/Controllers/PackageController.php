<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller {
    public function index() {
        $packages = Package::all();
        return view('packages.index', compact('packages'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:gym,sessions,both',
            'price' => 'required|numeric',
            'duration_days' => 'required|integer',
        ]);

        Package::create($request->all());
        return redirect()->back()->with('success', 'تم إضافة الباقة بنجاح!');
    }
}
