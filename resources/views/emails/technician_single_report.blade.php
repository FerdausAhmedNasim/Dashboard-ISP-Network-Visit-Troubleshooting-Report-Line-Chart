<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Technician Report Summary</title>
    <style>
        /* ✅ Reset */
        body, table, td, p {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333333;
            font-size: 15px;
            line-height: 1.5;
        }
        body {
            background-color: #f4f4f4;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            padding: 25px;
        }
        h2 {
            color: #0056b3;
            text-align: center;
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table th, .info-table td {
            text-align: left;
            padding: 10px 12px;
        }
        .info-table th {
            background-color: #007bff;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        .info-table td {
            background-color: #f9f9f9;
            border-bottom: 1px solid #e1e1e1;
        }
        .badge {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 6px;
            color: #fff;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-success { background-color: #28a745; }
        .badge-warning { background-color: #ffc107; color: #000; }
        .badge-danger { background-color: #dc3545; }
        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hello, {{ ucfirst(strtolower($technician->technician_name)) }}</h2>

        <p>Here is the report summary for your assigned ticket:</p>

        @foreach ($reports as $report)
            @php
                // ✅ Issue Category Decode
                $issues = is_string($report->issueCategory)
                    ? json_decode($report->issueCategory, true)
                    : $report->issueCategory;

                if (is_array($issues)) {
                    $issues = array_map(fn($item) => ucfirst(strtolower($item)), $issues);
                    $issueText = implode(', ', $issues);
                } else {
                    $issueText = ucfirst(strtolower($issues ?? 'N/A'));
                }

                // ✅ Status Badge
                $badgeClass = match(strtolower($report->status)) {
                    'completed' => 'badge-success',
                    'pending' => 'badge-warning',
                    'cancelled', 'failed' => 'badge-danger',
                    default => 'badge-warning'
                };

                $statusText = ucfirst(strtolower($report->status));
            @endphp

            <table class="info-table">
                <tr>
                    <th>Ticket ID</th>
                    <td>{{ strtoupper($report->ticketId) }}</td>
                </tr>
                <tr>
                    <th>Company Name</th>
                    <td>{{ ucfirst(strtolower($report->companyName)) }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ ucfirst(strtolower($report->address)) }}</td>
                </tr>
                <tr>
                    <th>Contact Person</th>
                    <td>{{ ucfirst(strtolower($report->contactPerson)) }}</td>
                </tr>
                <tr>
                    <th>Issue Category</th>
                    <td>{{ $issueText }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><span class="badge {{ $badgeClass }}">{{ $statusText }}</span></td>
                </tr>
                <tr>
                    <th>Visit Date</th>
                    <td>{{ \Carbon\Carbon::parse($report->visitDate)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <th>Visit Time</th>
                    <td>{{ $report->visitTime ? \Carbon\Carbon::parse($report->visitTime)->format('h:i A') : 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Problem Description</th>
                    <td>{{ ucfirst(strtolower($report->problemDescription ?? 'N/A')) }}</td>
                </tr>
            </table>
        @endforeach

        <div class="footer">
            <p>Thank you for being part of the <strong>ISP Network Team</strong>.<br>
            &copy; {{ date('Y') }} ISP Network. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>
