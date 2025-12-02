<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISP Network Visit & Troubleshooting Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .form-content {
            padding: 40px;
        }

        .section {
            margin-bottom: 35px;
        }

        .section-title {
            font-size: 18px;
            color: #2c3e50;
            border-bottom: 2px solid #667eea;
            padding-bottom: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: 600;
            color: #34495e;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        input[type="time"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: inherit;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
        }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
        }

        .checkbox-item label {
            margin: 0;
            font-weight: normal;
            cursor: pointer;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .radio-item {
            display: flex;
            align-items: center;
        }

        .radio-item input[type="radio"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
        }

        .radio-item label {
            margin: 0;
            font-weight: normal;
            cursor: pointer;
        }

        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        button {
            padding: 14px 40px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-print {
            background: #34495e;
            color: white;
        }

        .btn-print:hover {
            background: #2c3e50;
        }

        .btn-reset {
            background: #e74c3c;
            color: white;
        }

        .btn-reset:hover {
            background: #c0392b;
        }


        .logout-container {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #bb2d3b;
        }


        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
            }

            .btn-container {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .checkbox-group {
                grid-template-columns: 1fr;
            }

            .form-content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>


    <div class="container">
        <div class="header">
            <h1>ISP Network Visit & Troubleshooting Report</h1>
            <p>Corporate User Support Documentation</p>
        </div>
        <div class="logout-container">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">🔴 Log Out</button>
            </form>
        </div>
        <div class="form-content">
            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <h5 class="text-danger mb-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Please fix the following errors:
                    </h5>
                    <ul class="mb-0" style="color: #b30000; font-weight: 500;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form id="reportForm" action="{{ route('report.save') }}" method="POST">
                @csrf
                @method('POST')
                <!-- Visit Information -->
                <div class="section">
                    <div class="section-title">Visit Information</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Visit Date</label>
                            <input type="date" name="visitDate" required>
                        </div>
                        <div class="form-group">
                            <label>Visit Time</label>
                            <input type="time" name="visitTime" required>
                        </div>
                    </div>
                    {{-- <div class="form-row">
                        <div class="form-group">
                            <label>Ticket/Job ID</label>
                            <input type="text" name="ticketId" placeholder="e.g., TKT-2025-0001" required>
                        </div>
                    </div> --}}
                </div>

                <!-- Corporate Client Information -->
                <div class="section">
                    <div class="section-title">Corporate Client Information</div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Company Name</label>
                            <input type="text" name="companyName" required>
                        </div>
                        {{-- <div class="form-group">
                            <label>Client ID</label>
                            <input type="text" name="clientId" required>
                        </div> --}}
                    </div>
                    <div class="form-group full-width">
                        <label>Business Address</label>
                        <input type="text" name="address" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Contact Person</label>
                            <input type="text" name="contactPerson" required>
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" name="contactNumber" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>Connection Type</label>
                            <select name="connectionType" required>
                                <option value="">Select...</option>
                                <option value="fiber">Fiber Optic</option>
                                <option value="dedicated">Dedicated Line</option>
                                <option value="wireless">Wireless</option>
                                <option value="vpn">VPN</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                    </div>
                </div>


                <!-- Issue Details -->
                <div class="section">
                    <div class="section-title">Issue Details</div>
                    <div class="form-group">
                        <label>Issue Category</label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="noInternet" name="issueCategory[]" value="noInternet">
                                <label for="noInternet">No Internet Connection</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="slowSpeed" name="issueCategory[]" value="slowSpeed">
                                <label for="slowSpeed">Slow Speed</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="intermittent" name="issueCategory[]" value="intermittent">
                                <label for="intermittent">Intermittent Connection</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="hardware" name="issueCategory[]" value="hardware">
                                <label for="hardware">Hardware Issue</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="configuration" name="issueCategory[]" value="configuration">
                                <label for="configuration">Configuration Problem</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="networkDown" name="issueCategory[]" value="networkDown">
                                <label for="networkDown">Network Down</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Problem Description</label>
                        <textarea name="problemDescription" placeholder="Detailed description of the issue..." required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Issue Start Time</label>
                            <input type="datetime-local" name="issueStartTime">
                        </div>
                        <div class="form-group">
                            <label>Priority Level</label>
                            <select name="priority" required>
                                <option value="">Select...</option>
                                <option value="critical">Critical</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Diagnostics Performed -->
                <div class="section">
                    <div class="section-title">Diagnostics Performed</div>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="pingTest" name="diagnostics[]" value="pingTest">
                            <label for="pingTest">Ping Test</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="speedTest" name="diagnostics[]" value="speedTest">
                            <label for="speedTest">Speed Test</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="cableCheck" name="diagnostics[]" value="cableCheck">
                            <label for="cableCheck">Cable Inspection</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="routerCheck" name="diagnostics[]" value="routerCheck">
                            <label for="routerCheck">Router/Modem Check</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="signalTest" name="diagnostics[]" value="signalTest">
                            <label for="signalTest">Signal Strength Test</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="portTest" name="diagnostics[]" value="portTest">
                            <label for="portTest">Port Testing</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Diagnostic Results</label>
                        <textarea name="diagnosticResults" placeholder="Enter test results, measurements, readings..."></textarea>
                    </div>
                </div>


                <!-- Root Cause Analysis -->
                <div class="section">
                    <div class="section-title">Root Cause Analysis</div>
                    <div class="form-group">
                        <label>Identified Problem</label>
                        <textarea name="identifiedProblem" placeholder="What caused the issue?" required></textarea>
                    </div>
                </div>

                <!-- Action Taken -->
                <div class="section">
                    <div class="section-title">Action Taken</div>
                    <div class="form-group">
                        <label>Resolution Steps</label>
                        <textarea name="resolutionSteps" placeholder="Describe all actions taken to resolve the issue..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Equipment Replaced/Added</label>
                        <input type="text" name="equipmentChanged" placeholder="List any hardware changes">
                    </div>
                </div>

                <!-- Status & Follow-up -->
                <div class="section">
                    <div class="section-title">Status & Follow-up</div>
                    <div class="form-group">
                        <label>Issue Status</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" id="resolved" name="status" value="resolved" required>
                                <label for="resolved">Resolved</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="partiallyResolved" name="status"
                                    value="partiallyResolved">
                                <label for="partiallyResolved">Partially Resolved</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="pending" name="status" value="pending">
                                <label for="pending">Pending</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="escalated" name="status" value="escalated">
                                <label for="escalated">Escalated</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Follow-up Required</label>
                        <textarea name="followUp" placeholder="Any pending actions or follow-up visits needed?"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Time Spent (Hours)</label>
                            <input type="text" name="timeSpent" placeholder="e.g., 2.5">
                        </div>
                        <div class="form-group">
                            <label>Next Visit Date (if needed)</label>
                            <input type="date" name="nextVisit">
                        </div>
                    </div>
                </div>

                <!-- Client Feedback -->
                {{-- <div class="section">
                    <div class="section-title">Client Feedback</div>
                    <div class="form-group">
                        <label>Client Comments</label>
                        <textarea name="clientComments" placeholder="Any feedback from the client..."></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Client Signature</label>
                            <input type="text" name="clientSignature" placeholder="Client name">
                        </div>
                    </div>
                </div> --}}

                <!-- Buttons -->
                <div class="btn-container">
                    <button type="submit" class="btn-submit">Submit Report</button>
                    <button type="button" class="btn-print" onclick="window.print()">Print Report</button>
                    <button type="reset" class="btn-reset">Reset Form</button>
                </div>
            </form>
        </div>
    </div>


</body>

</html>
