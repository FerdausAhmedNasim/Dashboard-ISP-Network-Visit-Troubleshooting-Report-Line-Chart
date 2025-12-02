<!-- yajra DataTable -->


<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Admin | Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <meta name="title" content="AdminLTE | Dashboard v3" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description"
        content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance." />
    <meta name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant" />
    <meta name="supported-color-schemes" content="light dark" />

    {{-- Use asset() for public folder reference --}}
    <link rel="preload" href="{{ asset('css/adminlte.css') }}" as="style" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" media="print"
        onload="this.media='all'" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
    {{-- Use asset() for public folder reference --}}
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
        integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .logout-btn {
            background-color: #dc3545 !important;
            color: white !important;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            margin-left: 10px;
        }

        .logout-btn:hover {
            background-color: #bb2d3b !important;
        }

        .stylish-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            transition: all 0.3s ease;
            width: 100%;
        }

        .stylish-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }

        .notification-bell {
            position: relative;
            margin-right: 15px;
        }

        .notification-dropdown {
            min-width: 350px;
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-item {
            border-left: 4px solid #007bff;
            margin-bottom: 8px;
        }

        .notification-item:last-child {
            margin-bottom: 0;
        }

        .chart-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        .sidebar-menu .nav-item {
            margin-bottom: 10px;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <!-- Navigation Header -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav ms-auto">

                    <!-- Fullscreen Toggle -->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>

                    <!-- Logout Button -->
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="logout-btn" aria-label="Logout">
                                <i class="bi bi-box-arrow-right"></i> Log Out
                            </button>
                        </form>

                    </li>
                </ul>
            </div>
        </nav>



        <!-- Sidebar -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ url('/super-admin/dashboard') }}" class="brand-link" aria-label="ISP Network Dashboard">
                    <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">ISP Network</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        aria-label="Main navigation" data-accordion="false" id="navigation">

                        <li class="nav-item">
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ url('/reports') }}" class="btn btn-lg fw-semibold shadow-sm stylish-btn"
                                    aria-label="View all reports">
                                    <i class="bi bi-list-check"></i> Show All Reports
                                </a>
                            </div>
                        </li>

                        <li class="nav-item">
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ url('/status-change') }}"
                                    class="btn btn-lg fw-semibold shadow-sm stylish-btn" aria-label="Change status">
                                    <i class="bi bi-arrow-repeat"></i> Status Change
                                </a>
                            </div>
                        </li>
                        {{-- Status Change History --}}
                        <li class="nav-item">
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ url('/status-change-history') }}"
                                    class="btn btn-lg fw-semibold shadow-sm stylish-btn" aria-label="Change status">
                                    <i class="bi bi-arrow-repeat"></i> Status Change <br> History
                                </a>
                            </div>
                        </li>

                        <li class="nav-item">
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ url('/technicians') }}"
                                    class="btn btn-lg fw-semibold shadow-sm stylish-btn"
                                    aria-label="View technicians list">
                                    <i class="bi bi-people"></i> Technicians
                                </a>
                            </div>
                        </li>
                        <!-- Additional Menu Items -->
                        <li class="nav-item">
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ url('/settings') }}" class="btn btn-lg fw-semibold shadow-sm stylish-btn"
                                    aria-label="System settings">
                                    <i class="bi bi-gear"></i> Settings
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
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
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">
                <strong>Version</strong> 1.0.0
            </div>
            <strong>
                Copyright &copy; 2025
                <a href="https://github.com/FerdausAhmedNasim" target="_blank" class="text-decoration-none">
                    Ferdaus Ahmed Nasim
                </a>.
            </strong>
            A Laravel Developer. All rights reserved.
        </footer>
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
