<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TechnicianAssignController extends Controller
{
    public function assignTechnician($report_id, $technician_id)
    {
        // ✅ রিপোর্ট এবং টেকনিশিয়ান খুঁজে বের করো
        $report = Report::findOrFail($report_id);
        $technician = Technician::findOrFail($technician_id);


        // ✅ ইউজারকে ইমেইল পাঠাও
        $this->sendMailToUser($report, $technician);

        // return response()->json(['success' => true, 'message' => 'Technician assigned and email sent successfully!']);
        return response()->json(['success' => true,'technician_name' => $technician->name]);
    }

    private function sendMailToUser($report, $technician)
    {
        $userEmail = $report->email ?? 'user@example.com';
        $subject = 'Technician Assigned for Your Ticket #' . $report->ticketId;

        $message = view('emails.technician-assigned', compact('report', 'technician'))->render();

        Mail::html($message, function ($mail) use ($userEmail, $subject) {
            $mail->to($userEmail)
                ->subject($subject);
        });
    }
}
