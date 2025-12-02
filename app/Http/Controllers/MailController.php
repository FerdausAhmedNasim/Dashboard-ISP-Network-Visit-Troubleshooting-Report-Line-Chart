<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendMail($reportId, $technicianId)
    {
        try {
            $report = Report::findOrFail($reportId);
            $technician = Technician::findOrFail($technicianId);


            // ইমেইল পাঠানোের জন্য ডেটা প্রস্তুত করা

            $data = [
                'ticketId' => $report->ticketId,
                'companyName' => $report->companyName,
                'address' => $report->address,
                'contactPerson' => $report->contactPerson,
                'email' => $report->email,
                'connectionType' => $report->connectionType,
                'problemDescription' => $report->problemDescription,
                'identifiedProblem' => $report->identifiedProblem,
                'resolutionSteps' => $report->resolutionSteps,
                'status' => $report->status,
                'equipmentChanged' => $report->equipmentChanged,
                'issueCategory' => collect(json_decode($report->issueCategory, true))
                    ->map(fn($item) => ucfirst(str_replace('_', ' ', $item)))
                    ->implode(', '),
                'diagnostics' => collect(json_decode($report->diagnostics, true))
                    ->map(fn($item) => ucfirst(str_replace('_', ' ', $item)))
                    ->implode(', '),
                'diagnosticResults' => $report->diagnosticResults,
                'priority' => $report->priority,
            ];

            Mail::send('emails.report_to_technician', $data, function ($message) use ($technician, $report) {
                $message->to($technician->email)
                    ->subject('New Report Assigned - Ticket #' . $report->ticketId);
            });

            return response()->json(['success' => 'Mail sent successfully to technician!']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
