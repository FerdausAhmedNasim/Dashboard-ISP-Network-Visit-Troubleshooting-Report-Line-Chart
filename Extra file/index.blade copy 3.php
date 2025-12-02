<!-- laravel by deffault -->
<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>ISP Network | All Reports</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <meta name="supported-color-schemes" content="light dark" />

    {{-- CSS --}}
    <link rel="preload" href="{{ asset('css/adminlte.css') }}" as="style" />
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}" />
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> --}}

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    @endif

    <style>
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

        .sidebar-menu .nav-item {
            margin-bottom: 10px;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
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

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        {{-- Header --}}
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav ms-auto">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">🔴 Log Out</button>
                    </form>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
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



                        <li class="nav-item">
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ url('/technicians') }}" class="btn btn-lg fw-semibold shadow-sm stylish-btn"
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

        {{-- Main Content --}}
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0 text-primary">📋 All Reports</h3>
                        </div>
                        <div class="col-sm-6 text-end no-print">
                            <a href="{{ url('/super-admin/dashboard') }}" class="btn btn-dark">⚙️ Admin Panel</a>
                            <button onclick="window.print()" class="btn btn-dark">🖨️ Print</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="card shadow-sm">
                        <div class="card-body">

                            <form action="{{ url('/reports') }}" method="GET" class="row g-3 align-items-end">

                                {{-- Issue Category ফিল্টার --}}
                                <div class="col-md-4 col-lg-3">
                                    <label for="issueCategory" class="form-label fw-bold">Issue Category</label>
                                    <select name="issueCategory" id="issueCategory" class="form-select">
                                        <option value="all">-- All Categories --</option>
                                        {{-- এখানে আপনার সকল Issue Category মানগুলি যোগ করুন --}}
                                        <option value="hardware"
                                            {{ request('issueCategory') == 'hardware' ? 'selected' : '' }}>Hardware
                                        </option>
                                        <option value="software"
                                            {{ request('issueCategory') == 'software' ? 'selected' : '' }}>Software
                                        </option>
                                        <option value="configuration"
                                            {{ request('issueCategory') == 'configuration' ? 'selected' : '' }}>
                                            Configuration</option>
                                        {{-- ... অন্যান্য মান ... --}}
                                    </select>
                                </div>

                                {{-- Priority ফিল্টার --}}
                                <div class="col-md-4 col-lg-3">
                                    <label for="priority" class="form-label fw-bold">Priority</label>
                                    <select name="priority" id="priority" class="form-select">
                                        <option value="all">-- All Priorities --</option>
                                        {{-- এখানে আপনার সকল Priority মানগুলি যোগ করুন --}}
                                        <option value="critical"
                                            {{ request('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>
                                            High</option>
                                        <option value="medium"
                                            {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        {{-- ... অন্যান্য মান ... --}}
                                    </select>
                                </div>

                                {{-- Status ফিল্টার --}}
                                <div class="col-md-4 col-lg-3">
                                    <label for="status" class="form-label fw-bold">Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="all">-- All Statuses --</option>
                                        {{-- এখানে আপনার সকল Status মানগুলি যোগ করুন --}}
                                        <option value="pending"
                                            {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="completed"
                                            {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="on-hold"
                                            {{ request('status') == 'on-hold' ? 'selected' : '' }}>On Hold</option>
                                        {{-- ... অন্যান্য মান ... --}}
                                    </select>
                                </div>

                                {{-- Search এবং Reset বাটন --}}
                                <div class="col-md-12 col-lg-3 d-flex justify-content-end">
                                    <button type="submit" class="btn stylish-btn me-2" style="width: 120px;">
                                        <i class="bi bi-funnel"></i> Filter
                                    </button>
                                    <a href="{{ url('/reports') }}" class="btn btn-outline-secondary"
                                        style="width: 120px;">
                                        <i class="bi bi-x-circle"></i> Reset
                                    </a>
                                </div>
                            </form>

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

                                    <tbody>
                                        @forelse($data as $item)
                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>{{ $item->visitDate }}</td>
                                                <td>{{ $item->visitTime }}</td>
                                                <td>{{ $item->ticketId }}</td>
                                                <td>{{ $item->companyName }}</td>
                                                <td>{{ $item->clientId }}</td>
                                                <td>{{ $item->address }}</td>
                                                <td>{{ $item->contactPerson }}</td>
                                                <td>{{ $item->contactNumber }}</td>
                                                <td>{{ $item->email }}</td>
                                                <td>{{ $item->connectionType }}</td>
                                                <td>
                                                    @php
                                                        $issues = json_decode($item->issueCategory, true);
                                                    @endphp

                                                    @if (is_array($issues))
                                                        @foreach ($issues as $issue)
                                                            <span
                                                                class="badge bg-info text-dark">{{ $issue }}</span>
                                                        @endforeach
                                                    @else
                                                        {{ $item->issueCategory }}
                                                    @endif
                                                </td>
                                                <td>{{ $item->problemDescription }}</td>
                                                <td>{{ $item->issueStartTime }}</td>
                                                <td>{{ $item->priority }}</td>
                                                <td>
                                                    @php
                                                        $diagnostics = json_decode($item->diagnostics, true);
                                                    @endphp

                                                    @if (is_array($diagnostics))
                                                        @foreach ($diagnostics as $diag)
                                                            <span class="badge bg-success">{{ $diag }}</span>
                                                        @endforeach
                                                    @else
                                                        {{ $item->diagnostics }}
                                                    @endif
                                                </td>
                                                <td>{{ $item->diagnosticResults }}</td>
                                                <td>{{ $item->identifiedProblem }}</td>
                                                <td>{{ $item->resolutionSteps }}</td>
                                                <td>{{ $item->equipmentChanged }}</td>
                                                <td>{{ $item->status }}</td>
                                                <td>{{ $item->followUp }}</td>
                                                <td>{{ $item->timeSpent }}</td>
                                                <td>{{ $item->nextVisit }}</td>
                                                <td>{{ $item->clientComments }}</td>
                                                <td>
                                                    @if ($item->clientSignature)
                                                        <img src="{{ asset('storage/' . $item->clientSignature) }}"
                                                            alt="Signature" width="80">
                                                    @else
                                                        <span class="text-muted">No Signature</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="26" class="text-center text-danger">No Reports Found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            {{-- Add the pagination links here with top margin --}}
                            <div class="d-flex justify-content-center mt-4">
                                {{ $data->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- Footer --}}
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Anything you want</div>
            <strong>
                Copyright &copy; 2025
                <a href="https://github.com/FerdausAhmedNasim" target="_blank" class="text-decoration-none">
                    Ferdaus Ahmed Nasim
                </a>.
            </strong>
            @Ferdaus Ahmed Nasim. A Laravel Developer. All rights reserved.
        </footer>
    </div>

    {{-- JS --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

</body>

</html>
