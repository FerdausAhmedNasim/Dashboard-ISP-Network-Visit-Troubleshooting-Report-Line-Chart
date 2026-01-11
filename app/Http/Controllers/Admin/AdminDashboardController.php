<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report; // ⬅️ MUST
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 🔴 এই লাইন না থাকলেই error হচ্ছে
        $reports = Report::latest()->get();

        return view('admin.dashboard', [
            'reports' => $reports
        ]);
    }
}
