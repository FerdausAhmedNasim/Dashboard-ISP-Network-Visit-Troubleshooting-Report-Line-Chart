<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Technician Report Summary</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            padding: 30px;
        }
        .container {
            max-width: 850px;
            margin: auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 25px 30px;
        }
        h2 {
            color: #0056b3;
            text-align: center;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #007bff;
            color: #fff;
            padding: 10px;
            text-align: left;
            text-transform: uppercase;
            font-size: 14px;
        }
        td {
            border: 1px solid #dee2e6;
            padding: 10px;
            font-size: 14px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #777;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 6px;
            color: #fff;
            font-weight: bold;
            font-size: 12px;
        }
        .badge-success { background-color: #28a745; }
        .badge-warning { background-color: #ffc107; color: #000; }
        .badge-danger { background-color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hello, {{ ucfirst(strtolower($technician->technician_name)) }}</h2>

        <p>Here is the summary of your assigned reports:</p>

        @if($reports->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Company Name</th>
                        <th>Address</th>
                        <th>Issue Category</th>
                        <th>Status</th>
                        <th>Visit Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        @php
                            // issueCategory decode + প্রথম অক্ষর Capital, বাকিগুলো small
                            $issues = is_string($report->issueCategory)
                                ? json_decode($report->issueCategory, true)
                                : $report->issueCategory;

                            if (is_array($issues)) {
                                $issues = array_map(fn($item) => ucfirst(strtolower($item)), $issues);
                                $issueText = implode(', ', $issues);
                            } else {
                                $issueText = ucfirst(strtolower($issues));
                            }

                            // status color badge
                            $badgeClass = match(strtolower($report->status)) {
                                'completed' => 'badge-success',
                                'pending' => 'badge-warning',
                                'cancelled', 'failed' => 'badge-danger',
                                default => 'badge-warning'
                            };

                            $statusText = ucfirst(strtolower($report->status));
                        @endphp
                        <tr>
                            <td>{{ ucfirst(strtolower($report->ticketId)) }}</td>
                            <td>{{ ucfirst(strtolower($report->companyName)) }}</td>
                            <td>{{ ucfirst(strtolower($report->address)) }}</td>
                            <td>{{ $issueText }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $statusText }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($report->visitDate)->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No reports assigned yet.</p>
        @endif

        <div class="footer">
            <p>Thank you for being part of the <strong>ISP Network Team</strong>.<br>
            &copy; {{ date('Y') }} ISP Network. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>
