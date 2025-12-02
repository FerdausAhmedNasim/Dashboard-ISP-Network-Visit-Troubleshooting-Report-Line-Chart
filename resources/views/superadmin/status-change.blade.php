<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Status Change</title>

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" media="print"
        onload="this.media='all'" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
    {{-- Use asset() for public folder reference --}}
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}" />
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



        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .form-select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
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

                    <a href="{{ url('/super-admin/dashboard') }}" class="btn btn-dark">⚙️ Admin Panel</a>
                    <button onclick="window.print()" class="btn btn-dark">🖨️ Print</button>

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
                                <a href="{{ url('/status-change-history') }}"
                                    class="btn btn-lg fw-semibold shadow-sm stylish-btn" aria-label="Change status">
                                    <i class="bi bi-arrow-repeat"></i> Status Change History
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
        <main class="app-main">

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="container-fluid">
                            {{-- Table for status change --}}
                            <h3 class="mb-3">Report Status Change</h3>

                            <table class="table table-bordered align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>ID</th>
                                        <th>Ticket ID</th>
                                        <th>Contact Person</th>
                                        <th>Email</th>
                                        <th>Company Name</th>
                                        <th>Issue Category</th>
                                        <th>Status Change</th>
                                        <th>Technician Name</th>
                                        <th>Email Sent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reports as $report)
                                        <tr>
                                            <td>{{ $report->id }}</td>
                                            <td>{{ $report->ticketId }}</td>
                                            <td>{{ $report->contactPerson }}</td>
                                            <td>{{ $report->email }}</td>
                                            <td>{{ $report->companyName }}</td>

                                            {{-- Issue Category --}}
                                            <td>
                                                @php
                                                    $issues = json_decode($report->issueCategory, true);
                                                @endphp

                                                @if (is_array($issues))
                                                    @foreach ($issues as $issue)
                                                        <span
                                                            class="badge bg-info text-dark">{{ $issue }}</span>
                                                    @endforeach
                                                @else
                                                    {{ $report->issueCategory }}
                                                @endif
                                            </td>

                                            {{-- Status Change Dropdown --}}
                                            <td>
                                                <select class="form-select status-select"
                                                    data-id="{{ $report->id }}">
                                                    <option value="">-- Select Status --</option>
                                                    <option value="resolved"
                                                        {{ $report->status == 'resolved' ? 'selected' : '' }}>Resolved
                                                    </option>
                                                    <option value="partiallyResolved"
                                                        {{ $report->status == 'partiallyResolved' ? 'selected' : '' }}>
                                                        Partially Resolved</option>
                                                    <option value="pending"
                                                        {{ $report->status == 'pending' ? 'selected' : '' }}>Pending
                                                    </option>
                                                    <option value="escalated"
                                                        {{ $report->status == 'escalated' ? 'selected' : '' }}>
                                                        Escalated</option>
                                                </select>
                                            </td>

                                            {{-- Technician select --}}
                                            <td>
                                                <select class="form-select technician-select"
                                                    data-id="{{ $report->id }}" name="technician_id" required>
                                                    <option value="">-- Select Technician --</option>
                                                    @foreach ($technicians as $technician)
                                                        <option value="{{ $technician->id }}"
                                                            {{ $report->technician_id == $technician->id ? 'selected' : '' }}>
                                                            {{ $technician->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            {{-- Send Email --}}
                                            <td>
                                                @if ($report->technician_id)
                                                    <button class="btn btn-info btn-sm send-mail-btn"
                                                        data-report-id="{{ $report->id }}"
                                                        data-technician-id="{{ $report->technician_id }}">
                                                        ✉️ Send Mail To Technician
                                                    </button>
                                                @else
                                                    <button class="btn btn-secondary btn-sm" disabled
                                                        title="No technician assigned">
                                                        🚫 No Technician
                                                    </button>
                                                @endif
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{-- End table --}}
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Anything you want</div>
                                {{-- success: function(response) {

                        alert('👨‍🔧 Technician updated successfully!');

                    }, --}}
            <strong>
                Copyright &copy; 2025&nbsp;
                <a href="https://github.com/FerdausAhmedNasim" target="_blank" class="text-decoration-none">Ferdaus
                    Ahmed Nasim</a>.
            </strong>
            @Ferdaus Ahmed Nasim. A Laravel Developer. All rights reserved.
        </footer>
    </div>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
       <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>

        $(document).ready(function() {

            // ✅ STATUS CHANGE

            $('.status-select').on('change', function() {

                let id = $(this).data('id');

                let status = $(this).val();

                $.ajax({

                    url: `/status-change/${id}`,

                    method: 'PUT',

                    data: {

                        _token: $('meta[name="csrf-token"]').attr('content'),

                        status: status

                    },

                
                    error: function() {

                        alert('❌ Something went wrong while updating status!');

                    }

                });

            });



            // ✅ TECHNICIAN CHANGE

            $('.technician-select').on('change', function() {

                let id = $(this).data('id');

                let technician_id = $(this).val();



                $.ajax({

                    url: `/status-change/${id}`,

                    method: 'PUT',

                    data: {

                        _token: $('meta[name="csrf-token"]').attr('content'),

                        technician_id: technician_id

                    },

                    success: function(response) {

                        alert('👨‍🔧 Technician updated successfully!');

                    },

                    error: function(xhr) {

                        alert('❌ Something went wrong while updating technician!');

                        console.log(xhr.responseText);

                    }

                });

            });

        });

    </script>
    {{-- ******************************************************
    {{-- Send Mail  to  technician --}}
    {{-- ****************************************************** --}}
    <script>
        $(document).ready(function() {
            $('.send-mail-btn').on('click', function(e) {
                e.preventDefault();

                let reportId = $(this).data('report-id');
                let technicianId = $(this).data('technician-id');
                let button = $(this);

                button.prop('disabled', true).html('📨 Sending...');

                $.ajax({
                    url: `/send-mail/${reportId}/${technicianId}`,
                    method: 'GET',
                    success: function(response) {
                        alert('✅ ' + response.success);
                        button.removeClass('btn-info').addClass('btn-success').html(
                            '✅ Mail Sent');
                    },
                    error: function(xhr) {
                        let message = '❌ Failed to send mail!';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            message = '❌ ' + xhr.responseJSON.error;
                        }
                        alert(message);
                        button.prop('disabled', false).html('✉️ Send Mail To Technician');
                    }
                });
            });
        });
    </script>

    {{-- ****************************************************** --}}
    {{-- Alert msg for every Status Change --}}
    {{-- ****************************************************** --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".status-select").forEach(select => {
                select.addEventListener("change", function() {
                    const reportId = this.dataset.id;
                    const status = this.value;
                    console.log(status);

                    if (status === '') return;

                    // ✅ AJAX রিকোয়েস্ট পাঠানো
                    fetch(`/reports/${reportId}/status-update`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                status
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            console.log(data);
                            if (data.success) {
                                alert(data.message);
                            } else {
                                alert("Failed to update status!");
                            }
                        })
                        .catch(err => console.error(err));
                });
            });
        });
    </script>
    {{-- ************************************************************** --}}
    {{-- 📧 Send Email to Client when Technician Selected --}}
    {{-- ************************************************************** --}}
    <script>
        $(document).ready(function() {

            $('.technician-select').on('change', function() {
                let reportId = $(this).data('id');
                let technicianId = $(this).val();

                if (technicianId === '') return; // কিছু না সিলেক্ট করলে কিছুই করবে না

                // লোডিং ইফেক্ট
                let selectBox = $(this);
                selectBox.prop('disabled', true);

                $.ajax({
                    url: `/assign-technician/${reportId}/${technicianId}`,
                    method: 'GET',
                    success: function(response) {
                        // ✅ টেকনিশিয়ানের নাম alert-এ দেখাও
                        alert('✅ Technician "' + response.technician_name +
                            '" has been assigned and email sent to user!');
                        selectBox.prop('disabled', false);
                    },
                    error: function(xhr) {
                        let msg = '❌ Failed to send mail!';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            msg = '❌ ' + xhr.responseJSON.error;
                        }
                        alert(msg);
                        selectBox.prop('disabled', false);
                    }
                });
            });

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".status-select").forEach(select => {
                select.addEventListener("change", function() {
                    const reportId = this.dataset.id;
                    const status = this.value;

                    if (status === '') return;

                    fetch(`/reports/${reportId}/status-update`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                status
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                // ✅ সুন্দর popup দেখাও
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: data.message,
                                    showConfirmButton: false,
                                    timer: 2500
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed!',
                                    text: 'Status update failed!',
                                });
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Something went wrong!',
                            });
                        });
                });
            });
        });
    </script>



</body>

</html>
