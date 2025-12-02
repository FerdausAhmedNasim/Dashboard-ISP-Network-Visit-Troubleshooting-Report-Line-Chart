<!-- laravel by deffault -->

<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Mail\ReportMail;
use Illuminate\Support\Str;
use App\Mail\UserReportMail;
use Illuminate\Http\Request;
use App\Events\ReportSubmitted;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;


class ReportControllerCopy extends Controller
{
    // রিপোর্ট লিস্ট দেখানোর জন্য
    public function index(Request $request)
    {

        $query = Report::latest();


        if ($request->filled('issueCategory') && $request->issueCategory !== 'all') {

            $query->where('issueCategory', 'like', '%' . $request->issueCategory . '%');
        }


        if ($request->filled('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }


        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $data = $query->paginate(10);
        return view('superadmin.index', compact('data'));
    }

    public function store(Request $request)
    {
        try {
            $data = $request->all();

            // Checkbox ফিল্ডগুলোকে JSON আকারে রূপান্তর
            $data['issueCategory'] = json_encode($request->input('issueCategory', []));
            $data['diagnostics']   = json_encode($request->input('diagnostics', []));

            if (empty($data['ticketId'])) {
                $data['ticketId'] = 'TKT-' . date('YmdHis') . rand(100, 999);
            }

            $data['status']   = $data['status'] ?? 'Pending';
            $data['priority'] = $data['priority'] ?? 'Medium';
            $data['visitDate'] = $data['visitDate'] ?? now()->toDateString();

            $report = Report::create($data);

            // ইমেইল পাঠানো ও ইভেন্ট
            event(new ReportSubmitted($report));

            $mailData = [
                'subject' => 'New Report Submitted',
                'title' => 'User Report Submitted Successfully',
                'body' => 'We have received your report. Our team will review it soon.',
            ];

            Mail::to(Auth::user()->email)->send(new UserReportMail($mailData));
            Mail::to('isdbbisewroundnasim@gmail.com')->send(new ReportMail($mailData));

            return redirect()->route('report.print', $report->id)
                ->with('success', 'Report submitted and emails sent successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }


    public function print($id)
    {
        $report = Report::findOrFail($id);

        // Decode JSON fields (checkbox)
        $report->issueCategory = is_string($report->issueCategory) ? json_decode($report->issueCategory) : (is_array($report->issueCategory) ? $report->issueCategory : []);
        $report->diagnostics = $report->diagnostics ? json_decode($report->diagnostics) : [];

        return view('report_print', compact('report'));
    }
}
