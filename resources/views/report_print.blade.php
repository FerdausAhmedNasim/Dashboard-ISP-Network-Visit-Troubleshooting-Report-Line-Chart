<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technical Report</title>
    <style>
        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            position: fixed;
            top: 30px;
            right: 170px;
            /* Position to the left of the print button */
            z-index: 1000;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #bb2d3b;
        }

        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        .stylish-btn {
            background: linear-gradient(135deg, #6c63ff, #5a54e0);
            color: #fff !important;
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            transition: all 0.3s ease;
        }

        .stylish-btn:hover {
            background: linear-gradient(135deg, #5a54e0, #4338ca);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(90, 84, 224, 0.4);
            text-decoration: none;
        }

        .stylish-btn:active {
            transform: scale(0.97);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8fafc;
            padding: 20px;
        }

        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            overflow: hidden;
        }

        .report-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .report-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .report-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .report-content {
            padding: 40px;
        }

        .section {
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }

        .section-header {
            background: #f7fafc;
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1rem;
        }

        .section-content {
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .info-group {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            color: #2d3748;
            font-size: 1rem;
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 4px;
            border-left: 4px solid #667eea;
        }

        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 5px;
        }

        .checkbox-item {
            background: #edf2f7;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            color: #4a5568;
            border: 1px solid #cbd5e0;
        }

        .text-content {
            background: #f8fafc;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #48bb78;
            white-space: pre-wrap;
            line-height: 1.8;
        }

        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #e2e8f0;
        }

        .signature-box {
            text-align: center;
            padding: 20px;
            border: 2px dashed #cbd5e0;
            border-radius: 8px;
            background: #f7fafc;
        }

        .signature-label {
            font-weight: 600;
            margin-bottom: 15px;
            color: #4a5568;
        }

        .signature-image {
            max-width: 200px;
            max-height: 80px;
            margin: 10px auto;
            border: 1px solid #e2e8f0;
            background: white;
            padding: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-completed {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-pending {
            background: #fed7d7;
            color: #742a2a;
        }

        .status-in-progress {
            background: #feebcb;
            color: #744210;
        }

        .priority-high {
            background: #fed7d7;
            color: #c53030;
        }

        .priority-medium {
            background: #feebcb;
            color: #dd6b20;
        }

        .priority-low {
            background: #c6f6d5;
            color: #22543d;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .print-button:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .report-container {
                box-shadow: none;
                margin: 0;
            }

            .print-button,
            .logout-btn {
                display: none;
            }
        }

        .empty-value {
            color: #a0aec0;
            font-style: italic;
        }

        @media print {
            body {
                /* Set background to white for printing */
                background: white !important;
                /* Remove body padding for max print area */
                padding: 0 !important;
                /* Set a standard print font size */
                font-size: 10pt;
                /* Adjust margins for more space on the page */
                margin: 0.5in;
            }

            .report-container {
                /* Remove box shadow for a cleaner print */
                box-shadow: none !important;
                /* Allow the container to use the full page width */
                max-width: 100% !important;
                margin: 0 !important;
                /* Ensure the background is white */
                background: white !important;
            }

            /* Important: Hide all elements that are NOT part of the report */
            .print-button,
            .logout-btn,
            .no-print,
            .text-end.mb-3,
            .d-flex.justify-content-between.mb-3 {
                display: none !important;
            }

            /* Keep the header background/colors for a professional look */
            .report-header {
                background: #667eea !important;
                /* Use a solid color instead of gradient if gradient fails to print */
                -webkit-print-color-adjust: exact;
                /* Force color printing in webkit browsers */
                print-color-adjust: exact;
                color: white !important;
            }

            /* Ensure all sections and their borders print */
            .section,
            .section-header,
            .info-value,
            .text-content,
            .signature-box {
                border-color: #cbd5e0 !important;
            }

            /* Manage page breaks better */
            .section {
                /* Avoid breaking sections across pages where possible */
                page-break-inside: avoid;
                margin-bottom: 20px;
                /* Reduce margin for print density */
            }

            /* Force signatures to the next page if they get cut off */
            .signature-section {
                page-break-before: auto;
                /* Changed from 'always' to 'auto' for better flow */
                page-break-inside: avoid;
            }

            /* Force background colors/styles for section elements */
            .section-header,
            .info-value,
            .text-content,
            .status-badge,
            .checkbox-item {
                background-color: #f7fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Ensure grid layout respects the width */
            .section-content {
                display: block !important;
                /* Change grid to block for simple flow in print */
            }

            .info-group {
                width: 48%;
                /* Adjust width to fit two columns side-by-side */
                display: inline-block;
                /* Allow groups to sit next to each other */
                vertical-align: top;
                margin-bottom: 10px;
            }

            /* Full width items in the original grid */
            .info-group[style*="grid-column: 1 / -1"] {
                width: 100%;
                display: block;
            }

            /* Set a reasonable width for the signature boxes */
            .signature-section {
                display: flex;
                justify-content: space-around;
                gap: 20px;
            }

            .signature-box {
                flex: 1;
                /* Distribute space evenly */
                max-width: 48%;
                /* Ensure it's not too wide */
            }
        }
    </style>
</head>

<body>
    <!-- Logout Button - Positioned at top right -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">🔴 Log Out</button>
    </form>
    <!-- Print Button -->
    <button class="print-button" onclick="window.print()">🖨️ Print Report</button>

    <!-- Report Container -->
    <div class="report-container">
        <!-- Header Section -->
        <div class="report-header">
            <h1 class="report-title">Technical Service Report</h1>
            <p class="report-subtitle">Comprehensive Service Documentation</p>
        </div>
        <div class="report-content">
            <!-- Basic Information Section -->
            <div class="section">
                <div class="section-header">Basic Information</div>
                <div class="section-content">
                    <div class="info-group">
                        <div class="info-label">Ticket ID</div>
                        <div class="info-value">
                            {{ $report->ticketId ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Visit Date & Time</div>
                        <div class="info-value">
                            {{ $report->visitDate ?? '<span class="empty-value">Not Provided</span>' }}
                            at {{ $report->visitTime ?? '<span class="empty-value">Not Provided</span>' }}
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Time Spent</div>
                        <div class="info-value">
                            {{ $report->timeSpent ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>
                </div>
            </div>

            <!-- Client Information Section -->
            <div class="section">
                <div class="section-header">Client Information</div>
                <div class="section-content">
                    <div class="info-group">
                        <div class="info-label">Company Name</div>
                        <div class="info-value">
                            {{ $report->companyName ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>

                    {{-- <div class="info-group">
                        <div class="info-label">Client ID</div>
                        <div class="info-value">
                            {{ $report->clientId ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div> --}}

                    <div class="info-group">
                        <div class="info-label">Address</div>
                        <div class="info-value">
                            {{ $report->address ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Contact Person</div>
                        <div class="info-value">
                            {{ $report->contactPerson ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Contact Number</div>
                        <div class="info-value">
                            {{ $report->contactNumber ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $report->email ?? '<span class="empty-value">Not Provided</span>' }}
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Connection Type</div>
                        <div class="info-value">
                            {{ $report->connectionType ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>
                </div>
            </div>

            <!-- Issue & Diagnostic Information -->
            <div class="section">
                <div class="section-header">Issue & Diagnostic Information</div>
                <div class="section-content">
                    <div class="info-group">
                        <div class="info-label">Priority</div>
                        <div class="info-value">
                            @if ($report->priority)
                                <span class="status-badge priority-{{ strtolower($report->priority) }}">
                                    {{ $report->priority }}
                                </span>
                            @else
                                <span class="empty-value">Not Provided</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Issue Start Time</div>
                        <div class="info-value">
                            @if ($report->issueStartTime)
                                {{ \Carbon\Carbon::parse($report->issueStartTime)->format('M d, Y H:i') }}
                            @else
                                <span class="empty-value">Not Provided</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Issue Categories</div>
                        <div class="info-value">
                            @if (!empty($report->issueCategory))
                                <div class="checkbox-group">
                                    @foreach ($report->issueCategory as $category)
                                        <span class="checkbox-item">{{ $category }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="empty-value">No categories selected</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Diagnostics Performed</div>
                        <div class="info-value">
                            @if (!empty($report->diagnostics))
                                <div class="checkbox-group">
                                    @foreach ($report->diagnostics as $diagnostic)
                                        <span class="checkbox-item">{{ $diagnostic }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="empty-value">No diagnostics selected</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-group" style="grid-column: 1 / -1;">
                        <div class="info-label">Diagnostic Results</div>
                        <div class="info-value text-content">
                            {{ $report->diagnosticResults ?? '<span class="empty-value">No diagnostic results provided</span>' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Problem Details Section -->
            <div class="section">
                <div class="section-header">Problem Details</div>
                <div class="section-content">
                    <div class="info-group" style="grid-column: 1 / -1;">
                        <div class="info-label">Problem Description</div>
                        <div class="info-value text-content">
                            {{ $report->problemDescription ?? '<span class="empty-value">No problem description provided</span>' }}
                        </div>
                    </div>

                    <div class="info-group" style="grid-column: 1 / -1;">
                        <div class="info-label">Identified Problem</div>
                        <div class="info-value text-content">
                            {{ $report->identifiedProblem ?? '<span class="empty-value">No identified problem provided</span>' }}
                        </div>
                    </div>

                    <div class="info-group" style="grid-column: 1 / -1;">
                        <div class="info-label">Resolution Steps</div>
                        <div class="info-value text-content">
                            {{ $report->resolutionSteps ?? '<span class="empty-value">No resolution steps provided</span>' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resolution & Follow-up -->
            <div class="section">
                <div class="section-header">Resolution & Follow-up</div>
                <div class="section-content">
                    <div class="info-group">
                        <div class="info-label">Equipment Changed</div>
                        <div class="info-value">
                            {{ $report->equipmentChanged ?? '<span class="empty-value">Not Provided</span>' }}</div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            @if ($report->status)
                                <span
                                    class="status-badge status-{{ strtolower(str_replace(' ', '-', $report->status)) }}">
                                    {{ $report->status }}
                                </span>
                            @else
                                <span class="empty-value">Not Provided</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Next Visit</div>
                        <div class="info-value">
                            {{ $report->nextVisit ?? '<span class="empty-value">Not scheduled</span>' }}</div>
                    </div>

                    <div class="info-group" style="grid-column: 1 / -1;">
                        <div class="info-label">Follow-up Actions</div>
                        <div class="info-value text-content">
                            {{ $report->followUp ?? '<span class="empty-value">No follow-up actions required</span>' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- <!-- Client Feedback -->
            <div class="section">
                <div class="section-header">Client Feedback</div>
                <div class="section-content">
                    <div class="info-group" style="grid-column: 1 / -1;">
                        <div class="info-label">Client Comments</div>
                        <div class="info-value text-content">
                            {{ $report->clientComments ?? '<span class="empty-value">No client comments provided</span>' }}
                        </div>
                    </div>
                </div>
            </div> --}}

            <!-- Signatures Section -->
            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-label">Client Signature</div>
                    @if (!empty($report->clientSignature))
                        <div class="signature-text">{{ $report->clientSignature }}</div>
                    @else
                        <div class="empty-value" style="padding: 20px;">No Signature</div>
                    @endif
                    <div style="margin-top: 10px;">Date: {{ $report->visitDate ?? 'N/A' }}</div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Auto-print option (uncomment if needed)
        // window.onload = function() {
        //     window.print();
        // };

        // Add page break for printing
        const style = document.createElement('style');
        style.innerHTML = `
            @media print {
                .section {
                    page-break-inside: avoid;
                }
                .signature-section {
                    page-break-before: always;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>
