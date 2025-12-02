<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TechnicianMail extends Mailable
{
    use Queueable, SerializesModels;

    public $technician;

public function __construct($technician, $reports)
{
    $this->technician = $technician;
    $this->reports = $reports;
}

public function build()
{
    return $this->subject('Technician Report Summary - '.$this->reports->first()->ticketId)
                ->view('emails.technician_report')
                ->with([
                    'technician' => $this->technician,
                    'reports' => $this->reports,
                ]);
}
}
