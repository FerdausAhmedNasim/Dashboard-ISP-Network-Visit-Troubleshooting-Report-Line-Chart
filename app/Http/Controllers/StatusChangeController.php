<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Technician;
use App\Mail\TechnicianMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\ReportStatusLog;


class StatusChangeController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 
    public function index()
    {
        $reports = Report::all();
        $technicians = Technician::all();

        return view('superadmin.status-change', compact('reports', 'technicians'));
    }

    public function indextoo()
    {
        $reportsStatus = ReportStatusLog::with('report')->paginate(20);


        // dd($reportsStatus);
        // $reports = Report::all();
        return view('superadmin.status-change-history', compact('reportsStatus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $report = Report::findOrFail($id);

        $data = [];
        $oldStatus = $report->status;
        $newStatus = $request->status ?? $oldStatus;

        // শুধু যেটা পাঠানো হয়েছে সেটাই আপডেট করো
        if ($request->has('status')) {
            $data['status'] = $newStatus;
        }

        if ($request->has('technician_id')) {
            $data['technician_id'] = $request->technician_id;
        }

        // Report টেবিল আপডেট
        $report->update($data);

        // ✅ যদি status পরিবর্তন হয়ে থাকে তাহলে log সংরক্ষণ করো
        if ($request->has('status') && $oldStatus !== $newStatus) {
            ReportStatusLog::create([
                'report_id'   => $report->id,
                'old_status'  => $oldStatus,
                'new_status'  => $newStatus,
                'changed_by'  => auth()->id() ?? null,
                'changed_at'  => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function sendMail($id)
    {
        $technician = Technician::find($id);
        
        if (!$technician || !$technician->email) {
            return response()->json(['error' => 'Technician not found or email missing.'], 404);
        }

        // Mail::to($technician->email)->send(new TechnicianMail($technician));
        

        return response()->json(['success' => 'Mail sent successfully to ' . $technician->email]);
    }
}
