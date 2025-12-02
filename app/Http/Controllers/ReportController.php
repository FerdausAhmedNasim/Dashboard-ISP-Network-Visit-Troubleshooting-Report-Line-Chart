<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Mail\ReportMail;
use Illuminate\Support\Str;
use App\Mail\UserReportMail;
use App\Mail\ReportResolvedMail;
use Illuminate\Http\Request;
use App\Events\ReportSubmitted;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{
    // রিপোর্ট লিস্ট দেখানোর জন্য
    // ReportController@index
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Report::latest()->get();
            return DataTables::of($data)
                ->addColumn('issueCategory', function ($row) {
                    $categories = json_decode($row->issueCategory, true);
                    if (is_array($categories)) {
                        $badges = '';
                        foreach ($categories as $cat) {
                            $badges .= '<span class="badge bg-primary me-1 mb-1">' . e($cat) . '</span>';
                        }
                        return $badges;
                    }
                    return '<span class="badge bg-light text-dark">' . e($row->issueCategory) . '</span>';
                })

                ->addColumn('diagnostics', function ($row) {
                    $diagnostics = json_decode($row->diagnostics, true);
                    if (is_array($diagnostics)) {
                        $list = '<ul class="list-unstyled mb-0">';
                        foreach ($diagnostics as $key => $value) {
                            $list .= '<li><i class="bi bi-cpu-fill text-info me-1"></i><strong>'
                                . ucfirst($key) . ':</strong> ' . e($value) . '</li>';
                        }
                        $list .= '</ul>';
                        return $list;
                    }
                    return '<span class="text-muted">' . e($row->diagnostics) . '</span>';
                })

                ->editColumn('priority', fn($r) => $r->priority ?? 'N/A')
                ->editColumn('status', fn($r) => $r->status ?? 'N/A')

                // Issue Category array -> comma separated string
                ->editColumn('issueCategory', function ($r) {
                    $categories = $r->issueCategory;

                    // যদি string আকারে JSON থাকে, decode করা
                    if (is_string($categories)) {
                        $categories = json_decode($categories, true);
                    }

                    // array থাকলে implode
                    return is_array($categories) ? implode(', ', $categories) : $categories ?? 'N/A';
                })

                // Diagnostics array -> comma separated string
                ->editColumn('diagnostics', function ($r) {
                    $diag = $r->diagnostics;
                    if (is_string($diag)) {
                        $diag = json_decode($diag, true);
                    }
                    return is_array($diag) ? implode(', ', $diag) : $diag ?? 'N/A';
                })

                ->editColumn('problemDescription', fn($r) => Str::limit($r->problemDescription, 50))
                ->editColumn('diagnosticResults', fn($r) => Str::limit($r->diagnosticResults, 30))
                ->editColumn('identifiedProblem', fn($r) => Str::limit($r->identifiedProblem, 30))
                ->editColumn('resolutionSteps', fn($r) => Str::limit($r->resolutionSteps, 30))
                ->editColumn('clientComments', fn($r) => Str::limit($r->clientComments, 30))
                ->addColumn('equipmentChanged', fn($r) => $r->equipmentChanged ? 'Yes' : 'No')
                ->make(true);
        }

        return view('superadmin.index');
    }


    public function store(Request $request)
    {
        // dd($request->all());
        try {
            // ✅ Validation
            $validated = $request->validate([
                'visitDate'         => 'nullable|date',
                'visitTime'         => 'nullable|string|max:50',
                'companyName'       => 'required|string|max:255',
                'clientId'          => 'nullable|string|max:255',
                'address'           => 'nullable|string|max:255',
                'contactPerson'     => 'required|string|max:255',
                'contactNumber'     => 'required|string|max:20',
                'email'             => 'nullable|email|max:255',
                'connectionType'    => 'nullable|string|max:100',
                'problemDescription' => 'nullable|string',
                'identifiedProblem' => 'nullable|string',
                'resolutionSteps'   => 'nullable|string',
                'equipmentChanged'  => 'nullable|string|max:255',
                'status'            => 'nullable|in:resolved,partiallyResolved,pending,escalated',
                'followUp'          => 'nullable|string',
                // 'timeSpent'         => 'nullable|string|max:50',
                'timeSpent' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
                'nextVisit'         => 'nullable|string|max:50',
                'clientComments'    => 'nullable|string',
                'clientSignature'   => 'nullable|string',
                'issueCategory'     => 'required|array|min:1',
                'diagnostics'       => 'nullable|array',
                'diagnosticResults' => 'nullable|string',
                'issueStartTime'    => 'nullable|date',
                'priority'          => 'nullable|in:critical,high,medium,low',
                'technician_id'     => 'nullable|integer|exists:technicians,id',
            ]);


            // ✅ Checkbox ফিল্ডগুলোকে JSON আকারে রূপান্তর
            $validated['issueCategory'] = json_encode($request->input('issueCategory', []));
            $validated['diagnostics']   = json_encode($request->input('diagnostics', []));
            // dd($validated);
            // ✅ Ticket ID auto generate
            if (empty($validated['ticketId'])) {
                $validated['ticketId'] = 'TKT-' . date('YmdHis') . rand(100, 999);
            }

            // ✅ Default মান সেট করা
            $validated['status']    = $validated['status'] ?? 'Pending';
            $validated['priority']  = $validated['priority'] ?? 'Medium';
            $validated['visitDate'] = $validated['visitDate'] ?? now()->toDateString();

            // ✅ Report তৈরি
            $report = Report::create($validated);

            // ✅ Event ট্রিগার
            event(new ReportSubmitted($report));

            // ✅ ইমেইল পাঠানো
            $mailData = [
                'subject' => 'New Report Submitted',
                'title'   => 'User Report Submitted Successfully',
                'body'    => 'We have received your report. Our team will review it soon.',
            ];

            Mail::to(Auth::user()->email)->send(new UserReportMail($mailData));
            // Send To Admin
            Mail::to('isdbbisewroundnasim@gmail.com')->send(new ReportMail($mailData));

            return redirect()->route('report.print', $report->id)
                ->with('success', 'Report submitted and emails sent successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Send to user email

    public function updateStatus(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        // ✅ স্ট্যাটাস আপডেট
        $report->status = $request->status;
        $report->save();

        $message = '✅ Status updated successfully!';

        // ✅ যদি Resolved হয় তাহলে ইমেইল পাঠাও
        if ($request->status === 'resolved' && $report->email) {
            try {
                // ✅ issueCategory কে সুন্দরভাবে রূপান্তর করো (array → text)
                $issues = is_array(json_decode($report->issueCategory, true))
                    ? implode(', ', json_decode($report->issueCategory, true))
                    : $report->issueCategory;

                $report->formattedIssues = $issues; // extra field pass করার জন্য

                Mail::to($report->email)->send(new ReportResolvedMail($report));

                $message = '✅ Status updated successfully & email sent to user!';
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Status updated but failed to send email: ' . $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'report' => $report,
            'message' => $message,
        ]);
    }

    // 🎫 Blade পেজ দেখানোর মেথড
    public function ticketCheck($ticketId)
    {
        $report = Report::with('technician')->where('ticketId', $ticketId)->first();

        if (!$report) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json([
            'report' => $report,
            'technician' => $report->technician
        ]);
    }


    // 🔍 AJAX সার্চ মেথড
    public function searchTicket(Request $request)
    {
        $ticketId = $request->ticketId;

        $report = Report::where('ticketId', $ticketId)->first();

        if (!$report) {
            return response()->json(['error' => '❌ Ticket not found!']);
        }

        return response()->json(['report' => $report]);
    }

    public function sendFeedback(Request $request)
    {
        $request->validate([
            'feedback' => 'required|string',
            'ticketId' => 'required|string',
        ]);

        $data = [
            'ticketId' => $request->ticketId,
            'feedback' => $request->feedback,
        ];

        try {
            Mail::raw("Ticket ID: {$data['ticketId']}\n\nFeedback:\n{$data['feedback']}", function ($message) use ($data) {
                $message->to('isdbbisewroundnasim@gmail.com')
                    ->subject('Ticket Feedback: ' . $data['ticketId']);
            });

            return response()->json(['message' => 'Feedback sent successfully']);
        } catch (\Exception $e) {
            // Error debugging
            return response()->json(['message' => 'Failed to send feedback', 'error' => $e->getMessage()], 500);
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
