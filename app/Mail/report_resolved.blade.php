<!DOCTYPE html>
<html>
<head>
    <title>Report Resolved</title>
</head>
<body>
    <h2>Dear {{ $report->contactPerson }},</h2>

    <p>We are pleased to inform you that your issue with Ticket ID <strong>{{ $report->ticketId }}</strong>
       has been successfully resolved.</p>

    <p><strong>Company:</strong> {{ $report->companyName }}</p>
    <p><strong>Issue(s):</strong> 
        @if(is_array($report->issueCategory))
            {{ implode(', ', $report->issueCategory) }}
        @else
            {{ $report->issueCategory }}
        @endif
    </p>

    <p>Thank you for your patience.</p>
    <p>— Support Team</p>
</body>
</html>
