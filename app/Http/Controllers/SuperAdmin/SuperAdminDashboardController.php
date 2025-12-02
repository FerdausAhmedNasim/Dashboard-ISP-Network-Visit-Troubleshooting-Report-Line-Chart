<?php

namespace App\Http\Controllers\SuperAdmin;

use Carbon\Carbon;
use App\Models\Report;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {
        // 🔹 Status অনুযায়ী কাউন্ট
        $statusCounts = Report::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // 🔹 Issue Category JSON হিসেবে সেভ থাকলে সেটি ডিকোড করা হচ্ছে
        $rawCategoryCounts = Report::select('issueCategory')->get();

        $categoryCounts = [];
        foreach ($rawCategoryCounts as $report) {
            $categories = json_decode($report->issueCategory, true);
            if (is_array($categories)) {
                foreach ($categories as $category) {
                    $categoryCounts[$category] = ($categoryCounts[$category] ?? 0) + 1;
                }
            } elseif (!empty($report->issueCategory)) {
                // যদি JSON না হয়ে স্ট্রিং হয়
                $categoryCounts[$report->issueCategory] = ($categoryCounts[$report->issueCategory] ?? 0) + 1;
            }
        }

        // 🔹 Diagnostic Results কাউন্ট
        $diagnosticResults = Report::selectRaw('diagnosticResults, COUNT(*) as total')
            ->whereNotNull('diagnosticResults')
            ->where('diagnosticResults', '!=', '')
            ->groupBy('diagnosticResults')
            ->pluck('total', 'diagnosticResults')
            ->toArray();

        // 🔹 Priority অনুযায়ী কাউন্ট
        $priorityCounts = Report::selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority')
            ->toArray();

        // 🔹 সর্বশেষ 10টি রিপোর্ট (JSON ডিকোডসহ)
        $reports = Report::latest()
            ->take(10)
            ->with('technician')
            ->get()
            ->map(function ($report) {
                return [
                    'ticketId' => $report->ticketId,
                    'technician' => $report->technician ? $report->technician->technician_name : 'No Technician',
                    'issueType' => is_array($report->issueCategory)
                        ? $report->issueCategory
                        : json_decode($report->issueCategory, true),
                    'status' => $report->status,
                    'priority' => $report->priority,
                    'date' => Carbon::parse($report->visitDate)->format('d M Y')
                ];
            });

        // 🔹 সব ডেটা Blade ভিউতে পাঠানো হচ্ছে
        return view('superadmin.dashboard', compact(
            'statusCounts',
            'categoryCounts',
            'diagnosticResults',
            'priorityCounts',
            'reports'
        ));
    }
}
