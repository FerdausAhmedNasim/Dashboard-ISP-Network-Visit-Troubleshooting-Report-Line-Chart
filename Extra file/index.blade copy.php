<!-- yajra DataTable -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Reports</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath fill='%23FF0000' d='M64 160c-17.7 0-32 14.3-32 32V448h448V192c0-17.7-14.3-32-32-32H64zm160 80v-48c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v48c0 8.8-7.2 16-16 16h-32c-8.8 0-16-7.2-16-16zm-64 0v-48c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v48c0 8.8-7.2 16-16 16h-32c-8.8 0-16-7.2-16-16zm128-16v-32c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16h-32c-8.8 0-16-7.2-16-16zm64 0v-32c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16h-32c-8.8 0-16-7.2-16-16zM0 64C0 46.3 14.3 32 32 32H480c17.7 0 32 14.3 32 32V96c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V64z'/%3E%3C/svg%3E">

    <style>
        body {
            background-color: #f8f9fa;
            /* font-size: 20px; */
        }

        .logout-container {
            position: absolute;
            top: 33px;
            right: 325px;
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
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="logout-container">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">🔴 Log Out</button>
        </form>
    </div>
    <div class="container-fluid mt-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm no-print">
            <div class="container-fluid">
                <h4 class="text-primary fw-bold m-0">All Reports</h4>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ url('/super-admin/dashboard') }}" class="btn btn-dark">⚙️ Admin Panel</a>
                    <button onclick="window.print()" class="btn btn-dark">🖨️ Print Reports</button>
                </div>
            </div>
        </nav>
        <div class="card shadow-sm">
            <div class="card-body">
                {{-- 📋 DataTable --}}
                <div class="table-responsive">
                    <table id="reportTable" class="table table-bordered table-striped align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Visit Date</th>
                                <th>Visit Time</th>
                                <th>Ticket ID</th>
                                <th>Technician</th>
                                <th>Company Name</th>
                                <th>Client Id</th>
                                <th>Address</th>
                                <th>Contact Person</th>
                                <th>Contact Number</th>
                                <th>Email</th>
                                <th>Connection Type</th>
                                <th>Issue Category</th>
                                <th>Problem Description</th>
                                <th>Issue Start Time</th>
                                <th>Priority</th>
                                <th>Diagnostics</th>
                                <th>Diagnostic Results</th>
                                <th>Identify Problem</th>
                                <th>Resolution Steps</th>
                                <th>Equipment Changed</th>
                                <th>Status</th>
                                <th>Follow-up</th>
                                <th>Time Spent</th>
                                <th>Next Visit</th>
                                <th>Client Comments</th>
                                <th>Client Signature</th>
                                <th>Technician Signature</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ JS --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(function() {
            $('#reportTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url('/reports') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'visitDate',
                        name: 'visitDate'
                    },
                    {
                        data: 'visitTime',
                        name: 'visitTime'
                    },
                    {
                        data: 'ticketId',
                        name: 'ticketId'
                    },
                    {
                        data: 'technicianName',
                        name: 'technicianName'
                    },
                    {
                        data: 'companyName',
                        name: 'companyName'
                    },
                    {
                        data: 'clientId',
                        name: 'clientId'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'contactPerson',
                        name: 'contactPerson'
                    },
                    {
                        data: 'contactNumber',
                        name: 'contactNumber'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'connectionType',
                        name: 'connectionType'
                    },
                    {
                        data: 'issueCategory',
                        name: 'issueCategory'
                    },
                    {
                        data: 'problemDescription',
                        name: 'problemDescription'
                    },
                    {
                        data: 'issueStartTime',
                        name: 'issueStartTime'
                    },
                    {
                        data: 'priority',
                        name: 'priority',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'diagnostics',
                        name: 'diagnostics'
                    },
                    {
                        data: 'diagnosticResults',
                        name: 'diagnosticResults'
                    },
                    {
                        data: 'identifiedProblem',
                        name: 'identifiedProblem'
                    },
                    {
                        data: 'resolutionSteps',
                        name: 'resolutionSteps'
                    },
                    {
                        data: 'equipmentChanged',
                        name: 'equipmentChanged'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'followUp',
                        name: 'followUp'
                    },
                    {
                        data: 'timeSpent',
                        name: 'timeSpent'
                    },
                    {
                        data: 'nextVisit',
                        name: 'nextVisit'
                    },
                    {
                        data: 'clientComments',
                        name: 'clientComments'
                    },
                    {
                        data: 'clientSignature',
                        name: 'clientSignature'
                    },
                    {
                        data: 'techSignature',
                        name: 'techSignature'
                    },
                ],
                pageLength: 25,
                order: [
                    [0, 'desc']
                ]
            });
        });
    </script>
</body>

</html>
