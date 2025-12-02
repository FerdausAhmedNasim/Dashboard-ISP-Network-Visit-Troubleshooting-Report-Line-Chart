<?php

namespace App\Models;

use App\Models\ReportStatusLog;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{

    protected $table = 'reports'; // যদি টেবিলের নাম reports হয়

    protected $fillable = [
        'visitDate',
        'visitTime',
        'ticketId',
        'companyName',
        'clientId',
        'address',
        'contactPerson',
        'contactNumber',
        'email',
        'connectionType',
        'issueCategory',
        'problemDescription',
        'issueStartTime',
        'priority',
        'diagnostics',
        'diagnosticResults',
        'identifiedProblem',
        'resolutionSteps',
        'equipmentChanged',
        'status',
        'statusChanged',
        'followUp',
        'timeSpent',
        'nextVisit',
        'clientComments',
        'clientSignature',
        'technician_id'

    ];

    // যদি checkbox বা multiple input JSON আকারে স্টোর করতে চান
    protected $casts = [
        'issueCategory' => 'array',
        'diagnostics'   => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function technician()
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }
    public function statusLogs()
    {
        return $this->hasMany(ReportStatusLog::class, 'report_id');
    }
}
