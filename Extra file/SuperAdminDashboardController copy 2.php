<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Report;
use Illuminate\Http\Request;
use App\Events\ReportSubmitted;
use App\Http\Controllers\Controller;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {

        // রিপোর্ট টেবিল থেকে প্রয়োজনীয় ডেটা আনা
        $statusCounts = Report::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $categoryCounts = Report::selectRaw('JSON_UNQUOTE(JSON_EXTRACT(issueCategory, "$[0]")) as category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $diagnosticResults = Report::selectRaw('diagnosticResults, COUNT(*) as total')
            ->groupBy('diagnosticResults')
            ->pluck('total', 'diagnosticResults');

        $priorityCounts = Report::selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');
        $reports = Report::latest()->take(10)->get();

        // Real-time Notification Event Fire
        $report = Report::all()->first();
        // event(new ReportSubmitted($report));
        if ($report) {
            event(new ReportSubmitted($report));
        }

        return view('superadmin.dashboard', compact('statusCounts', 'categoryCounts', 'diagnosticResults', 'priorityCounts', 'reports'));
    }


    // Notification show kore
    // public function index()
    // {
    //     // প্রথমে ডাটাবেস থেকে কোনো report আনো
    //     $report = Report::all()->first();

    //     // তারপর event fire করো
    //     if ($report) {
    //         event(new ReportSubmitted($report));
    //     }

    //     // সবশেষে view রিটার্ন করো
    //     return view('superadmin.dashboard');
    // }
}
