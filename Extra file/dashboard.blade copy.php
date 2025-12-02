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

        <!-- 🔔 Notification Bell -->
        <div class="position-relative d-inline-block">
            <button id="notifBell" class="btn btn-light position-relative">
                🔔
                <span id="notifCount"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
            </button>

            <!-- Dropdown Notifications -->
            <div id="notifDropdown" class="dropdown-menu p-2" style="display:none; min-width:300px;">
                <div id="notifList" class="list-group"></div>
            </div>
        </div>

        <!-- 🔊 Sound File -->
        <audio id="notifSound" src="/sounds/notification.mp3" preload="auto"></audio>



        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                {{-- Use asset() for public folder reference --}}
                <a href="{{ url('/super-admin/dashboard') }}" class="brand-link">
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

                        <li class="nav-item">
                            {{-- Use asset() for public folder reference --}}
                            <div class="d-flex justify-content-between mb-3">
                                <!-- Show All Button -->
                                <a href="{{ url('/reports') }}" class="btn btn-lg fw-semibold shadow-sm stylish-btn">
                                    📋 Show All Reports
                                </a>
                            </div>
                        </li>

                        <li class="nav-item">
                            {{-- Use asset() for public folder reference --}}
                            <div class="d-flex justify-content-between mb-3">
                                <!-- Status Change Button -->
                                <a href="{{ url('/status-change') }}"
                                    class="btn btn-lg fw-semibold shadow-sm stylish-btn">
                                    🔄 Status Change
                                </a>
                            </div>
                        </li>

                        <li class="nav-item">
                            {{-- Use asset() for public folder reference --}}
                            <div class="d-flex justify-content-between mb-3">
                                <!-- Status Change Button -->
                                <a href="{{ url('/technesian-list') }}"
                                    class="btn btn-lg fw-semibold shadow-sm stylish-btn">
                                    ☰ Technesian list
                                </a>
                            </div>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Admin Dashboard</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item active" aria-current="page">Dashboard ISP Network Visit &
                                    Troubleshooting Report Line Chart</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        {{-- new line chart add app-header --}}
                        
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
            initializePusher();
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
                        categories: Object.keys(statusData).map(key => key.charAt(0).toUpperCase() + key.slice(1))
                    },
                    colors: ['#007bff'],
                    plotOptions: {
                        bar: {
                            borderRadius: 4,
                            horizontal: false,
                        }
                    }
                }).render();
            } else {
                document.querySelector("#status-chart").innerHTML = '<p class="text-muted text-center">No status data available</p>';
            }

            // 🟢 Issue Category Donut Chart
            if (document.querySelector("#category-chart") && Object.keys(categoryData).length > 0) {
                new ApexCharts(document.querySelector("#category-chart"), {
                    chart: {
                        type: 'donut',
                        height: 300
                    },
                    series: Object.values(categoryData),
                    labels: Object.keys(categoryData).map(key => {
                        if (key.startsWith('[')) {
                            return JSON.parse(key)[0] || 'Unknown';
                        }
                        return key || 'Unknown';
                    }),
                    colors: ['#28a745', '#20c997', '#198754', '#13653f', '#0d5030'],
                    legend: {
                        position: 'bottom'
                    }
                }).render();
            } else {
                document.querySelector("#category-chart").innerHTML = '<p class="text-muted text-center">No category data available</p>';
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
                        categories: Object.keys(diagnosticData).map(key => key.charAt(0).toUpperCase() + key.slice(1))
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
            } else {
                document.querySelector("#diagnostic-chart").innerHTML = '<p class="text-muted text-center">No diagnostic data available</p>';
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
                        categories: Object.keys(priorityData).map(key => key.charAt(0).toUpperCase() + key.slice(1))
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
            } else {
                document.querySelector("#priority-chart").innerHTML = '<p class="text-muted text-center">No priority data available</p>';
            }
        }

        function initializeStatistics() {
            // Calculate total reports
            const totalReports = Object.values(statusData).reduce((a, b) => a + b, 0);
            document.getElementById('totalReports').textContent = totalReports;

            // Calculate pending reports
            const pendingReports = statusData['Pending'] || statusData['pending'] || 0;
            document.getElementById('pendingReports').textContent = pendingReports;

            // Calculate resolved reports
            const resolvedReports = statusData['Completed'] || statusData['Resolved'] || statusData['completed'] || statusData['resolved'] || 0;
            document.getElementById('resolvedReports').textContent = resolvedReports;

            // Mock active technicians count - replace with actual data
            document.getElementById('activeTechnicians').textContent = '12';
        }

        function initializePusher() {
            // Pusher Configuration
            const pusher = new Pusher("{{ env('PUSHER_APP_KEY', 'your-pusher-key') }}", {
                cluster: "{{ env('PUSHER_APP_CLUSTER', 'mt1') }}",
                forceTLS: true,
                authEndpoint: '/broadcasting/auth',
                auth: {
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }
            });

            console.log('Pusher initialized:', pusher);

            const channel = pusher.subscribe('admin-notifications');
            const notifCount = document.getElementById('notifCount');
            const notifList = document.getElementById('notifList');
            const notifSound = document.getElementById('notifSound');

            let notificationCount = 0;
            let notifications = [];

            // Pusher connection events
            pusher.connection.bind('connected', function() {
                console.log('Pusher connected successfully!');
            });

            pusher.connection.bind('error', function(err) {
                console.error('Pusher connection error:', err);
            });

            channel.bind('subscription_succeeded', function() {
                console.log('Successfully subscribed to admin-notifications channel');
            });

            channel.bind('subscription_error', function(err) {
                console.error('Subscription error:', err);
            });

            channel.bind('report.submitted', function(data) {
                console.log('New notification received:', data);

                notificationCount++;
                notifCount.textContent = notificationCount;
                notifCount.style.display = 'inline-block';

                // Add notification to list
                const notification = {
                    id: Date.now(),
                    message: `🆕 New report by ${data.report.technicianName} (Ticket: ${data.report.ticketId})`,
                    timestamp: new Date().toLocaleTimeString(),
                    data: data.report
                };

                notifications.unshift(notification);
                updateNotificationList();

                // Play sound
                if (notifSound) {
                    notifSound.play().catch(e => console.log('Audio play failed:', e));
                }

                // Refresh charts and statistics
                setTimeout(() => {
                    location.reload();
                }, 3000);
            });

            function updateNotificationList() {
                if (notifications.length === 0) {
                    notifList.innerHTML = '<div class="text-center text-muted py-3">No new notifications</div>';
                    return;
                }

                notifList.innerHTML = notifications.map(notif => `
                <div class="list-group-item list-group-item-action notification-item" data-id="${notif.id}">
                    <div class="d-flex w-100 justify-content-between">
                        <p class="mb-1 small">${notif.message}</p>
                        <small class="text-muted">${notif.timestamp}</small>
                    </div>
                    <small class="text-muted">Client: ${notif.data.clientName} | Status: ${notif.data.status}</small>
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
        }

        // Load recent activity via API
        function loadRecentActivity() {
            fetch('/api/recent-activity')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    const tbody = document.getElementById('recentActivityBody');
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No recent activity found.</td></tr>';
                        return;
                    }

                    tbody.innerHTML = data.map(activity => `
                    <tr>
                        <td>${activity.ticketId || 'N/A'}</td>
                        <td>${activity.technician || 'N/A'}</td>
                        <td>${activity.issueType || 'N/A'}</td>
                        <td><span class="badge bg-${getStatusBadgeColor(activity.status)}">${activity.status || 'N/A'}</span></td>
                        <td><span class="badge bg-${getPriorityBadgeColor(activity.priority)}">${activity.priority || 'N/A'}</span></td>
                        <td>${activity.date || 'N/A'}</td>
                    </tr>
                `).join('');
                })
                .catch(error => {
                    console.error('Error loading activity:', error);
                    document.getElementById('recentActivityBody').innerHTML =
                        '<tr><td colspan="6" class="text-center text-danger">Error loading recent activity</td></tr>';
                });
        }

        function getStatusBadgeColor(status) {
            const statusColors = {
                'pending': 'warning',
                'completed': 'success',
                'in progress': 'primary',
                'resolved': 'success'
            };
            return statusColors[status?.toLowerCase()] || 'secondary';
        }

        function getPriorityBadgeColor(priority) {
            const priorityColors = {
                'high': 'danger',
                'medium': 'primary',
                'low': 'info'
            };
            return priorityColors[priority?.toLowerCase()] || 'secondary';
        }

        // Call this function if you want to load activity via AJAX
        // loadRecentActivity();
    </script>


    <!-- Pusher JS -->
    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
</body>

</html>