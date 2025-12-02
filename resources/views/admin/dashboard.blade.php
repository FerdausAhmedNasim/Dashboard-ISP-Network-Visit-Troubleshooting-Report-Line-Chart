<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Technician Dashboard</title>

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
    <style>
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
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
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

        <canvas>This is canva this is a canvas id</canvas>
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                {{-- Use asset() for public folder reference --}}
                <a href="{{ asset('#') }}" class="brand-link">
                    {{-- Use asset() for public folder reference --}}
                    <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">ISP Network </span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        aria-label="Main navigation" data-accordion="false" id="navigation">
                        {{-- <li class="nav-item menu-open">

                            <a href="{{ asset('#') }}" class="nav-link active">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li> --}}


                        <li class="nav-item">
                            {{-- Use asset() for public folder reference --}}
                            <div class="d-flex justify-content-between mb-3">
                                <!-- Show All Button -->
                                {{-- <a href="{{ url('') }}" class="btn btn-lg fw-semibold shadow-sm stylish-btn"> --}}
                                    📋 List All Client
                                </a>
                            </div>
                            </a>
                        </li>

                        {{-- <li class="nav-item">
                            <div class="d-flex justify-content-between mb-3">
                                <a href="{{ url('/') }}" class="btn btn-lg fw-semibold shadow-sm stylish-btn">
                                    🔄 List All Reports
                                </a>
                            </div>
                        </li> --}}


                    </ul>
                </nav>
            </div>
        </aside>
        <main class="app-main">
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        {{-- new line chart add app-header --}}
                        <div class="container-fluid">
                            <h2 class="mb-4 text-center fw-bold text-primary">🧰 Technician Dashboard</h2>

                            <table class="table table-bordered table-striped shadow-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Company Name</th>
                                        <th>Client ID</th>
                                        <th>Address</th>
                                        <th>Contact Person</th>
                                        <th>Contact Number</th>
                                        <th>Issue Category</th>
                                        <th>Status</th>
                                        </th>
                                        <th>Priority</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reports as $report)
                                        <tr>
                                            <td>{{ $report->id }}</td>
                                            <td>{{ $report->companyName }}</td>
                                            <td>{{ $report->clientId }}</td>
                                            <td>{{ $report->address }}</td>
                                            <td>{{ $report->contactPerson }}</td>
                                            <td>{{ $report->contactNumber }}</td>
                                            <td>
                                                @if (is_array($report->issueCategory))
                                                    {{ implode(', ', $report->issueCategory) }}
                                                @else
                                                    {{ $report->issueCategory }}
                                                @endif
                                            </td>
                                            <td>{{ $report->status }}</td>
                                            <td>{{ $report->priority }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No Reports Found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Anything you want</div>
            <strong>
                Copyright &copy; 2025&nbsp;
                <a href="https://github.com/FerdausAhmedNasim" target="_blank" class="text-decoration-none">Ferdaus
                    Ahmed Nasim</a>.
            </strong>
            @Ferdaus Ahmed Nasim. A Laravel Developer. All rights reserved.
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>


</body>

</html>
