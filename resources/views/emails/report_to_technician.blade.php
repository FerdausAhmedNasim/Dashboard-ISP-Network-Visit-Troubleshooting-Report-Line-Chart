<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Details</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9fafb;
            color: #333;
            padding: 20px;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .header {
            background-color: #2563eb;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
        }

        .content {
            padding: 20px 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 10px 8px;
            vertical-align: top;
        }

        th {
            background-color: #f1f5f9;
            width: 40%;
            color: #111827;
        }

        tr:nth-child(even) td {
            background-color: #f9fafb;
        }

        tr:nth-child(odd) td {
            background-color: #ffffff;
        }

        .footer {
            text-align: center;
            padding: 15px;
            background-color: #f1f5f9;
            color: #555;
            font-size: 14px;
        }

        .status {
            padding: 6px 10px;
            background: #dbeafe;
            color: #1e3a8a;
            border-radius: 5px;
            display: inline-block;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h2>🧾 Report Details - Ticket #{{ $ticketId }}</h2>
        </div>

        <div class="content">
            <table>
                <tr>
                    <th>Company Name</th>
                    <td>{{ $companyName }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $address }}</td>
                </tr>
                <tr>
                    <th>Contact Person</th>
                    <td>{{ $contactPerson }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $email }}</td>
                </tr>
                <tr>
                    <th>Connection Type</th>
                    <td>{{ $connectionType }}</td>
                </tr>
                <tr>
                    <th>Problem Description</th>
                    <td>{{ $problemDescription }}</td>
                </tr>
                <tr>
                    <th>Identified Problem</th>
                    <td>{{ $identifiedProblem }}</td>
                </tr>
                <tr>
                    <th>Resolution Steps</th>
                    <td>{{ $resolutionSteps }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><span class="status">{{ ucfirst($status) }}</span></td>
                </tr>
                <tr>
                    <th>Equipment Changed</th>
                    <td>{{ $equipmentChanged }}</td>
                </tr>
                <tr>
                    <th>Issue Category</th>
                    <td>{{ $issueCategory }}</td>
                </tr>
                <tr>
                    <th>Diagnostics</th>
                    <td>{{ $diagnostics }}</td>
                </tr>
                <tr>
                    <th>Diagnostic Results</th>
                    <td>{{ $diagnosticResults }}</td>
                </tr>
                <tr>
                    <th>Priority</th>
                    <td>{{ ucfirst($priority) }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            📬 This report was sent automatically from your system. <br>
            <small>© {{ date('Y') }} Your Company Name. All rights reserved.</small>
        </div>
    </div>

</body>
</html>
