<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-4 fw-bold text-primary">🔍 Ticket Check System</h2>

    <!-- Search Box -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="input-group">
                <input type="text" id="ticketId" class="form-control" placeholder="Enter Ticket ID">
                <button class="btn btn-primary" id="checkTicket">Check Ticket</button>
            </div>
            <small class="text-muted d-block mt-2">Please enter the Ticket ID and click Check Ticket to retrieve the report.</small>
        </div>
    </div>

    <!-- Result Section -->
    <div id="ticketResult" class="mt-4"></div>

    <!-- Feedback Form -->
    <div id="feedbackSection" class="card shadow-sm mt-4" style="display:none;">
        <div class="card-header bg-info text-white fw-bold">📝 Feedback</div>
        <div class="card-body">
            <form id="feedbackForm">
                <div class="mb-3">
                    <label for="feedback" class="form-label">Your Feedback</label>
                    <textarea class="form-control" id="feedback" name="feedback" rows="3"
                              placeholder="Write your feedback here..."></textarea>
                </div>
                <button type="submit" class="btn btn-success">Submit Feedback</button>
            </form>
            <div id="feedbackMessage" class="mt-2"></div>
        </div>
    </div>

    <!-- Print Button -->
    <div class="text-end mt-3" id="printBtnContainer" style="display:none;">
        <button class="btn btn-warning" id="printBtn">Print Report</button>
    </div>

</div>

<!-- Footer -->
<footer class="text-center mt-5 p-3 border-top">
    <p class="fw-bold mb-0">
        ISP Network Visit & Troubleshooting Report by Plexus Cloud @2025 — all rights reserved by Ferdaus Ahmed Nasim
    </p>
</footer>

<script>
$(document).ready(function() {

    // Enter key press
    $('#ticketId').keypress(function(e) {
        if (e.which === 13) $('#checkTicket').click();
    });

    $('#checkTicket').on('click', function() {
        let ticketId = $('#ticketId').val().trim();
        if(ticketId === '') { alert('Please enter a Ticket ID'); return; }

        $('#ticketResult').html('<div class="text-center text-secondary mt-3">⏳ Loading...</div>');
        $('#printBtnContainer').hide();

        $.ajax({
            url: `/ticket-check/${ticketId}`,
            type: 'GET',
            success: function(response) {
                if(!response || !response.report) {
                    $('#ticketResult').html('<div class="alert alert-danger mt-3">❌ No data found for this Ticket ID.</div>');
                    return;
                }

                let report = response.report;
                let technician = response.technician || {};

                // Issue Category
                let issueCategory = '';
                try { issueCategory = JSON.parse(report.issueCategory).map(i=>i.replace(/([A-Z])/g,' $1').replace(/\b\w/g,c=>c.toUpperCase()).trim()).join(', '); } catch { issueCategory = report.issueCategory || ''; }

                // Diagnostics
                let diagnostics = '';
                try { diagnostics = JSON.parse(report.diagnostics).map(i=>i.replace(/([A-Z])/g,' $1').replace(/\b\w/g,c=>c.toUpperCase()).trim()).join(', '); } catch { diagnostics = report.diagnostics || ''; }

                // Ticket + Technician HTML
                let html = `
                <div id="reportContent">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold">🎫 Ticket Details</div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr><th>Ticket ID</th><td>${report.ticketId}</td></tr>
                                    <tr><th>Company Name</th><td>${report.companyName || ''}</td></tr>
                                    <tr><th>Contact Person</th><td>${report.contactPerson || ''}</td></tr>
                                    <tr><th>Contact Number</th><td>${report.contactNumber || ''}</td></tr>
                                    <tr><th>Email</th><td>${report.email || ''}</td></tr>
                                    <tr><th>Connection Type</th><td>${report.connectionType || ''}</td></tr>
                                    <tr><th>Issue Category</th><td>${issueCategory}</td></tr>
                                    <tr><th>Problem Description</th><td>${report.problemDescription || ''}</td></tr>
                                    <tr><th>Issue Start Time</th><td>${report.issueStartTime || ''}</td></tr>
                                    <tr><th>Priority</th><td>${report.priority || ''}</td></tr>
                                    <tr><th>Diagnostics</th><td>${diagnostics}</td></tr>
                                    <tr><th>Diagnostic Results</th><td>${report.diagnosticResults || ''}</td></tr>
                                    <tr><th>Identified Problem</th><td>${report.identifiedProblem || ''}</td></tr>
                                    <tr><th>Resolution Steps</th><td>${report.resolutionSteps || ''}</td></tr>
                                    <tr><th>Status</th><td>${report.status || ''}</td></tr>
                                    <tr><th>Next Visit</th><td>${report.nextVisit || ''}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-success text-white fw-bold">👨‍🔧 Technician Details</div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr><th>Name</th><td>${technician.name || ''}</td></tr>
                                    <tr><th>Profession</th><td>${technician.profession || ''}</td></tr>
                                    <tr><th>Address</th><td>${technician.address || ''}</td></tr>
                                    <tr><th>Phone Number</th><td>${technician.phone_number || ''}</td></tr>
                                    <tr><th>Email</th><td>${technician.email || ''}</td></tr>
                                    <tr><th>Technician Name</th><td>${technician.technician_name || ''}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>`;

                $('#ticketResult').html(html);
                $('#printBtnContainer').show();
                $('#feedbackSection').show();

                // Feedback submit
                $('#feedbackForm').off('submit').on('submit', function(e){
                    e.preventDefault();
                    let feedback = $('#feedback').val().trim();
                    if(feedback === '') {
                        $('#feedbackMessage').html('<div class="alert alert-warning">Please write feedback before submitting.</div>');
                        return;
                    }

                    $.ajax({
                        url:'/send-feedback',
                        type:'POST',
                        data:{
                            _token:'{{ csrf_token() }}',
                            ticketId: $('#ticketId').val(),
                            feedback: feedback
                        },
                        success:function(){ 
                            $('#feedbackMessage').html('<div class="alert alert-success">✅ Feedback sent successfully!</div>');
                            $('#feedback').val('');
                        },
                        error:function(){
                            $('#feedbackMessage').html('<div class="alert alert-danger">⚠️ Failed to send feedback. Try again!</div>');
                        }
                    });
                });

            },
            error: function() {
                $('#ticketResult').html('<div class="alert alert-danger mt-3">⚠️ Something went wrong! Please try again.</div>');
            }
        });
    });

    // Print button
    $('#printBtn').on('click', function() {
        let content = document.getElementById('reportContent').innerHTML;
        let myWindow = window.open('', '', 'width=900,height=600');
        myWindow.document.write('<html><head><title>Print Ticket</title>');
        myWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
        myWindow.document.write('</head><body>');
        myWindow.document.write(content);
        myWindow.document.write('</body></html>');
        myWindow.document.close();
        myWindow.print();
    });

});
</script>

</body>
</html>
