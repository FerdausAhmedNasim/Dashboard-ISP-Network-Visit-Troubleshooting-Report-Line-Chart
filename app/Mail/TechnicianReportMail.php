<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TechnicianReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $technician;
    public $reports;

    /**
     * Create a new message instance.
     */
    public function __construct($technician, $reports)
    {
        $this->technician = $technician;
        $this->reports = $reports;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $ticketId = $this->reports->first()->ticketId ?? 'N/A';

        return $this->subject("Technician Report Summary - Ticket #{$ticketId}")
                    ->view('emails.technician_single_report')
                    ->with([
                        'technician' => $this->technician,
                        'reports' => $this->reports,
                    ]);
    }
}
