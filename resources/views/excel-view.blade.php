<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Excel Import</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.0/css/dataTables.dataTables.css" />
    <style>
        .form-mandatory:after {
            content: " *";
            color: red;
        }

        #loadingOverlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 24px;
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
    </style>
</head>

<body>
    <div class="container">
        <div id="loadingOverlay">Please wait, uploading...</div>
        @if(session('success'))
        <div class="alert alert-success alert-dismissible mt-4 mb-4" role="alert" id="success-alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible mt-4 mb-4" role="alert" id="error-alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
        @endif

        @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form id="excelUploadForm" action="{{ route('import-sheets') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mt-2">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 mt-4 mb-4">
                    <label class="form-label form-mandatory" for="zakwof_events">Select Event</label>
                    <select class="zakwof_events form-select" id="zakwof_events" name="zakwof_events" required>
                        <option value="">Select</option>
                        @foreach($zakwof_events as $zakwof_event)
                        <option value="{{ $zakwof_event->zakwof_post_id }}">{{ $zakwof_event->post_title }} , {{ $zakwof_event->post_name }} , {{ $zakwof_event->event_venue }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-5 col-lg-5 mt-4 mb-4">
                    <label class="form-label form-mandatory" for="emailer_name">Enter Campaign name</label>
                    <input type="text" name="emailer_name" id="emailer_name" class="form-control" required>
                </div>
                <div class="col-12 col-sm-6 col-md-2 col-lg-2 mt-4 mb-4">
                    <label class="form-label form-mandatory" for="emailer_date">Enter Campaign Date</label>
                    <input type="date" name="emailer_date" id="emailer_date" class="form-control" required>
                </div>
                <div class="col-12 col-sm-6 col-md-5 col-lg-5 mt-4 mb-4">
                    <label class="form-label form-mandatory" for="zakwof_events">Upload Excel</label> <a href="/sample.png" target="_blank">sample image</a>
                    <input type="file" name="file" class="form-control" required>
                    @error('file')
                    <div style="color: red;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 mt-4 mb-4">
                    <button type="submit" class="btn btn-md btn-success">Import Excel</button>
                </div>

            </div>
        </form>
        <div class="row mt-2">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 mt-4 mb-4">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Last Uploaded File</th>
                            <th>Campaign Name</th>
                            <th>Opens Count</th>
                            <th>Clicks Count</th>
                            <th>Bounces Count</th>
                            <th>Unopens Count</th>
                            <th>Unsubscribes Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($email_counts as $email_count)
                        <tr>
                            <td>{{ $email_count->file_name }}</td>
                            <td>{{ $email_count->campaign_name }}</td>
                            <td>{{ $email_count->opens_count }}</td>
                            <td>{{ $email_count->clicks_count }}</td>
                            <td>{{ $email_count->bounces_count }}</td>
                            <td>{{ $email_count->unopens_count }}</td>
                            <td>{{ $email_count->unsubscribes_count }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.0/js/dataTables.js"></script>
    <script>
        $(document).ready(function() {
            $('.zakwof_events').select2();
            let table = new DataTable('#myTable', {
                responsive: true
            });
        });
        const form = document.getElementById('excelUploadForm');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const successMessage = document.getElementById('successMessage');

        form.addEventListener('submit', function() {
            loadingOverlay.style.display = 'flex';
        });

        // Optional: hide overlay + reset form on success
        window.addEventListener('load', function() {
            // If success message is there, hide overlay and reset form
            if (successMessage) {
                loadingOverlay.style.display = 'none';
                form.reset();
            }
        });
        setTimeout(function() {
            let alert = document.getElementById('success-alert');
            if (alert) {
                // Bootstrap 5 way to close it programmatically
                let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 5000);
        setTimeout(function() {
            let alert = document.getElementById('error-alert');
            if (alert) {
                // Bootstrap 5 way to close it programmatically
                let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 5000);
    </script>
</body>