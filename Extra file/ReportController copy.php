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
use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{
    // রিপোর্ট লিস্ট দেখানোর জন্য
    public function index(Request $request)
    {
        // ✅ Ajax রিকোয়েস্ট হলে JSON রিটার্ন করবে
         if ($request->ajax()) {
        $data = Report::latest()->get();

        return DataTables::of($data)
            ->addColumn('priority', function ($row) {
                if ($row->priority == 'High') {
                    return '<span class="badge bg-danger">High</span>';
                } elseif ($row->priority == 'Medium') {
                    return '<span class="badge bg-primary">Medium</span>';
                } elseif ($row->priority == 'Low') {
                    return '<span class="badge bg-info">Low</span>';
                } else {
                    return '<span class="badge bg-secondary">' . ($row->priority ?? 'N/A') . '</span>';
                }
            })
            ->addColumn('status', function ($row) {
                if ($row->status == 'Completed') {
                    return '<span class="badge bg-success">Completed</span>';
                } elseif ($row->status == 'Pending') {
                    return '<span class="badge bg-warning text-dark">Pending</span>';
                } elseif ($row->status == 'In Progress') {
                    return '<span class="badge bg-primary">In Progress</span>';
                } else {
                    return '<span class="badge bg-secondary">' . ($row->status ?? 'N/A') . '</span>';
                }
            })
            ->editColumn('problemDescription', fn($r) => Str::limit($r->problemDescription, 50))
            ->editColumn('diagnostics', fn($r) => Str::limit($r->diagnostics, 30))
            ->editColumn('diagnosticResults', fn($r) => Str::limit($r->diagnosticResults, 30))
            ->editColumn('identifiedProblem', fn($r) => Str::limit($r->identifiedProblem, 30))
            ->editColumn('resolutionSteps', fn($r) => Str::limit($r->resolutionSteps, 30))
            ->editColumn('clientComments', fn($r) => Str::limit($r->clientComments, 30))
            ->addColumn('equipmentChanged', fn($r) => $r->equipmentChanged ? 'Yes' : 'No')
            ->rawColumns(['priority', 'status'])
            ->make(true);
        }
        //Report list blade view yajra data table use korar jonno
        return view('superadmin.index');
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
