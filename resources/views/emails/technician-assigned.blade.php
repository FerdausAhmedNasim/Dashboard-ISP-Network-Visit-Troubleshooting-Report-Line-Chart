<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Technician Assigned</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f6f8fa; margin: 0; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        h2 { color: #333; }
    </style>
</head>
<body>
<div class="container">
    <h2>Technician Assigned Successfully</h2>
    <p>Dear {{ $report->contactPerson ?? 'Customer' }},</p>
    <p>Your issue (Ticket ID: <strong>{{ $report->ticketId }}</strong>) has been assigned to a technician. Details are below:</p>

    <table>
        <tr><th>Company</th><td>{{ $report->companyName }}</td></tr>
        <tr><th>Issue Category</th><td>{{ is_array(json_decode($report->issueCategory, true)) ? implode(', ', json_decode($report->issueCategory, true)) : $report->issueCategory }}</td></tr>
        <tr><th>Diagnostics</th><td>{{ is_array(json_decode($report->diagnostics, true)) ? implode(', ', json_decode($report->diagnostics, true)) : $report->diagnostics }}</td></tr>
    </table>

    <h3>Assigned Technician:</h3>
    <table>
        <tr><th>Name</th><td>{{ $technician->name }}</td></tr>
        <tr><th>Profession</th><td>{{ $technician->profession }}</td></tr>
        <tr><th>Phone</th><td>{{ $technician->phone_number }}</td></tr>
        <tr><th>Email</th><td>{{ $technician->email }}</td></tr>
    </table>

    <p>Thank you for your patience.</p>
</div>
</body>
</html>
