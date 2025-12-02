<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Report Resolved Notification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .email-container {
            background: #ffffff;
            width: 80%;
            max-width: 600px;
            margin: 40px auto;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: #0d6efd;
            color: #fff;
            text-align: center;
            padding: 25px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
        }
        .content {
            padding: 25px 30px;
            color: #333;
        }
        .content p {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .ticket-info {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .ticket-info p {
            margin: 5px 0;
            font-size: 14px;
        }
        .footer {
            background: #f1f3f5;
            text-align: center;
            padding: 15px;
            font-size: 13px;
            color: #666;
        }
        .footer a {
            color: #0d6efd;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>Issue Resolved Successfully 🎉</h1>
        </div>

        <!-- Body -->
        <div class="content">
            <p>Dear <strong>{{ $report->contactPerson }}</strong>,</p>

            <p>We are pleased to inform you that your reported issue has been <strong>successfully resolved</strong>.</p>

            <div class="ticket-info">
                <p><strong>🎟️ Ticket ID:</strong> {{ $report->ticketId }}</p>
                <p><strong>🏢 Company:</strong> {{ $report->companyName }}</p>
                <p><strong>🧾 Issue(s):</strong> {{ $report->formattedIssues }}</p>
            </div>

            <p>Thank you for your patience and cooperation throughout the process.</p>

            <p>Best regards,<br>
            <strong>Support Team</strong></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated message. Please do not reply directly.</p>
            <p>Need help? <a href="mailto:support@example.com">Contact Support</a></p>
        </div>
    </div>
</body>
</html>
