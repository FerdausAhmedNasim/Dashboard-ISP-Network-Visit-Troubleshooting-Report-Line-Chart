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

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    @endif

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
                    <!-- Notification Bell -->
                    <li class="nav-item dropdown notification-bell">
                        <button class="btn btn-light position-relative" type="button" id="notifBell"
                            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                            <i class="bi bi-bell"></i>
                            <span id="notifCount"
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="display: none;">0</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notifBell"
                            id="notifDropdown">
                            <div class="dropdown-header">
                                <strong>Notifications</strong>
                                <button class="btn btn-sm btn-outline-secondary float-end" id="clearNotifications">
                                    Clear All
                                </button>
                            </div>
                            <div class="dropdown-divider"></div>
                            <div id="notifList" class="px-2">
                                <div class="text-center text-muted py-3" id="emptyNotif">
                                    No new notifications
                                </div>
                            </div>
                        </div>
                    </li>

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
                        <a href="{{ url('/super-admin/dashboard') }}" class="btn btn-dark">⚙️ Admin Panel</a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Notification Sound -->
        <audio id="notifSound" preload="auto">
            <source src="{{ asset('notification.mp3') }}" type="audio/mpeg">
        </audio>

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
                        <div class="container mt-4">
                            <h2>Technician List</h2>
                            <a href="{{ route('technicians.create') }}" class="btn btn-primary mb-3">+ Add
                                Technician</a>

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <table class="table table-bordered">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Profession</th>
                                    <th>Address</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Technician Name</th>
                                    <th>Action</th>
                                </tr>
                                @foreach ($technicians as $tech)
                                    <tr>
                                        <td>{{ $tech->id }}</td>
                                        <td>{{ $tech->name }}</td>
                                        <td>{{ $tech->profession }}</td>
                                        <td>{{ $tech->address }}</td>
                                        <td>{{ $tech->phone_number }}</td>
                                        <td>{{ $tech->email }}</td>
                                        <td>{{ $tech->technician_name }}</td>
                                        <td>
                                            <a href="{{ route('technicians.edit', $tech->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('technicians.destroy', $tech->id) }}"
                                                method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete this technician?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            <!-- Pagination Links -->
                            <div class="d-flex justify-content-center mt-3">
                                {{ $technicians->links() }}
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

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>

    <script>
        // Laravel থেকে ডেটা পাঠানো হচ্ছে JS এ
        const statusData = @json($statusCounts ?? []);
        const categoryData = @json($categoryCounts ?? []);
        const diagnosticData = @json($diagnosticResults ?? []);
        const priorityData = @json($priorityCounts ?? []);

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
            initializeStatistics();
            loadRecentActivity();
        });

        function initializeCharts() {
            // 🔵 Status Bar Chart
            if (document.querySelector("#status-chart") && Object.keys(statusData).length > 0) {
                new ApexCharts(document.querySelector("#status-chart"), {
                    chart: {
                        type: 'bar',
                        height: 300,
                        toolbar: {
                            show: false
                        }
                    },
                    series: [{
                        name: 'Reports',
                        data: Object.values(statusData)
                    }],
                    xaxis: {
                        categories: Object.keys(statusData)
                    },
                    colors: ['#007bff'],
                    plotOptions: {
                        bar: {
                            borderRadius: 4,
                            horizontal: false,
                        }
                    }
                }).render();
            }

            // 🟢 Issue Category Donut Chart
            if (document.querySelector("#category-chart") && Object.keys(categoryData).length > 0) {
                new ApexCharts(document.querySelector("#category-chart"), {
                    chart: {
                        type: 'donut',
                        height: 300
                    },
                    series: Object.values(categoryData),
                    labels: Object.keys(categoryData),
                    colors: ['#28a745', '#20c997', '#198754', '#13653f'],
                    legend: {
                        position: 'bottom'
                    }
                }).render();
            }

            // 🟡 Diagnostic Results Line Chart
            if (document.querySelector("#diagnostic-chart") && Object.keys(diagnosticData).length > 0) {
                new ApexCharts(document.querySelector("#diagnostic-chart"), {
                    chart: {
                        type: 'line',
                        height: 300,
                        toolbar: {
                            show: false
                        }
                    },
                    series: [{
                        name: 'Diagnostics',
                        data: Object.values(diagnosticData)
                    }],
                    xaxis: {
                        categories: Object.keys(diagnosticData)
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    colors: ['#ffc107'],
                    markers: {
                        size: 5
                    }
                }).render();
            }

            // 🔴 Priority Area Chart
            if (document.querySelector("#priority-chart") && Object.keys(priorityData).length > 0) {
                new ApexCharts(document.querySelector("#priority-chart"), {
                    chart: {
                        type: 'area',
                        height: 300,
                        toolbar: {
                            show: false
                        }
                    },
                    series: [{
                        name: 'Priority',
                        data: Object.values(priorityData)
                    }],
                    xaxis: {
                        categories: Object.keys(priorityData)
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    colors: ['#dc3545'],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.3,
                        }
                    }
                }).render();
            }
        }

        function initializeStatistics() {
            // Calculate total reports
            const totalReports = Object.values(statusData).reduce((a, b) => a + b, 0);
            document.getElementById('totalReports').textContent = totalReports;

            // Calculate pending reports (you might need to adjust this based on your status values)
            const pendingReports = statusData['Pending'] || statusData['pending'] || 0;
            document.getElementById('pendingReports').textContent = pendingReports;

            // Calculate resolved reports
            const resolvedReports = statusData['Resolved'] || statusData['resolved'] || 0;
            document.getElementById('resolvedReports').textContent = resolvedReports;

            // Mock active technicians count - replace with actual data
            document.getElementById('activeTechnicians').textContent = '12';
        }



        // Pusher Notification System
        const pusher = new Pusher("{{ env('PUSHER_APP_KEY', 'e04bf1e3215795978ac0') }}", {
            cluster: "{{ env('PUSHER_APP_CLUSTER', 'mt1') }}",
            forceTLS: true
        });

        const channel = pusher.subscribe('admin-notifications');
        const notifCount = document.getElementById('notifCount');
        const notifList = document.getElementById('notifList');
        const notifSound = document.getElementById('notifSound');
        const emptyNotif = document.getElementById('emptyNotif');

        let notificationCount = 0;
        let notifications = [];

        channel.bind('report.submitted', function(data) {
            notificationCount++;
            notifCount.textContent = notificationCount;
            notifCount.style.display = 'inline-block';

            // Add notification to list
            const notification = {
                id: Date.now(),
                message: `🆕 New report by ${data.report.technicianName} (Ticket: ${data.report.ticketId})`,
                timestamp: new Date().toLocaleTimeString()
            };

            notifications.unshift(notification);

            updateNotificationList();

            // Play sound
            if (notifSound) {
                notifSound.play().catch(e => console.log('Audio play failed:', e));
            }
        });

        function updateNotificationList() {
            if (notifications.length === 0) {
                notifList.innerHTML = '<div class="text-center text-muted py-3">No new notifications</div>';
                return;
            }

            notifList.innerHTML = notifications.map(notif => `
                <div class="list-group-item list-group-item-action notification-item" data-id="${notif.id}">
                    <div class="d-flex w-100 justify-content-between">
                        <p class="mb-1">${notif.message}</p>
                        <small>${notif.timestamp}</small>
                    </div>
                </div>
            `).join('');
        }

        // Clear all notifications
        document.getElementById('clearNotifications').addEventListener('click', function() {
            notificationCount = 0;
            notifications = [];
            notifCount.style.display = 'none';
            updateNotificationList();
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const notifBell = document.getElementById('notifBell');
            const notifDropdown = document.getElementById('notifDropdown');

            if (!notifBell.contains(event.target) && !notifDropdown.contains(event.target)) {
                const dropdown = new bootstrap.Dropdown(notifBell);
                dropdown.hide();
            }
        });
    </script>
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script>
        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher = new Pusher('e04bf1e3215795978ac0', {
            cluster: 'ap2'
        });

        var channel = pusher.subscribe('my-channel');
        channel.bind('my-event', function(data) {
            alert(JSON.stringify(data));
        });
    </script>
</body>

</html>
