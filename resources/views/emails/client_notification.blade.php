<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Technician Assigned</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f9fafb; color: #333; padding: 20px; }
        .box { max-width: 650px; margin: auto; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: #2563eb; color: white; text-align: center; padding: 15px; border-radius: 10px 10px 0 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #f1f5f9; }
        th { background: #f9fafb; color: #111; width: 40%; }
        .footer { text-align: center; font-size: 14px; padding: 15px; color: #666; background: #f9fafb; border-radius: 0 0 10px 10px; }
    </style>
</head>
<body>

    <div class="box">
        <div class="header">
            <h2>🧑‍🔧 Technician Assigned</h2>
            <p>Ticket #{{ $ticketId }}</p>
        </div>

        <div style="padding: 20px;">
            <p>Dear <strong>{{ $contactPerson }}</strong>,</p>
            <p>A technician has been assigned to resolve your issue. Here are the details:</p>

            <table>
                <tr><th>Company</th><td>{{ $companyName }}</td></tr>
                <tr><th>Address</th><td>{{ $address }}</td></tr>
                <tr><th>Connection Type</th><td>{{ $connectionType }}</td></tr>
                <tr><th>Problem Description</th><td>{{ $problemDescription }}</td></tr>
                <tr><th>Identified Problem</th><td>{{ $identifiedProblem }}</td></tr>
                <tr><th>Resolution Steps</th><td>{{ $resolutionSteps }}</td></tr>
                <tr><th>Status</th><td>{{ $status }}</td></tr>
                <tr><th>Priority</th><td>{{ $priority }}</td></tr>
                <tr><th>Issue Category</th><td>{{ $issueCategory }}</td></tr>
                <tr><th>Diagnostics</th><td>{{ $diagnostics }}</td></tr>
                <tr><th>Diagnostic Results</th><td>{{ $diagnosticResults }}</td></tr>
            </table>

            <h3 style="margin-top:20px;">👨‍🔧 Assigned Technician:</h3>
            <table>
                <tr><th>Name</th><td>{{ $technicianName }}</td></tr>
                <tr><th>Email</th><td>{{ $technicianEmail }}</td></tr>
                <tr><th>Phone</th><td>{{ $technicianPhone }}</td></tr>
            </table>
        </div>

        <div class="footer">
            📬 This is an automated email. Please do not reply.<br>
            © {{ date('Y') }} Your Company Name
        </div>
    </div>

</body>
</html>
