<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SIBUDE</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ url('public/admin') }}/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ url('public/admin') }}/assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="{{ url('public/admin') }}/assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ url('public/admin') }}/assets/vendors/font-awesome/css/font-awesome.min.css" />
    <link rel="stylesheet"
        href="{{ url('public/admin') }}/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">





    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ url('public/admin') }}/assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ url('public/admin') }}/assets/images/favicon.png" />
</head>

<<<<<<< HEAD
<body class="sidebar-light">
=======
<body>
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->

        <x-layout.navbar />
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            @if (session('success') )
                <div class="alert alert-success alert-dismissible fade show position-absolute mt-3 me-3"
                    style="z-index: 1050; width: auto;
                        top: 0; right: 0;
                        left: auto;
                    "
                    role="alert" id="successAlert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @elseif (session('error'))
                <div class="alert alert-danger alert-dismissible fade show position-absolute mt-3 me-3"
                    style="z-index: 1050; width: auto;
                        top: 0; right: 0;
                        left: auto;
                    "
                    role="alert" id="successAlert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <!-- partial:partials/_sidebar.html -->
            <x-layout.sidebar />
            <!-- partial -->
            <div class="main-panel">
                <div class="p-3">
                    {{ $slot }}
                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <x-layout.footer />
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ url('public/admin') }}/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ url('public/admin') }}/assets/vendors/chart.js/Chart.min.js"></script>
    <script src="{{ url('public/admin') }}/assets/vendors/jquery-circle-progress/js/circle-progress.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ url('public/admin') }}/assets/js/off-canvas.js"></script>
    <script src="{{ url('public/admin') }}/assets/js/hoverable-collapse.js"></script>
    <script src="{{ url('public/admin') }}/assets/js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="{{ url('public/admin') }}/assets/js/dashboard.js"></script>
    <!-- End custom js for this page -->

    <script>
        setTimeout(function() {
            let alert = document.getElementById('successAlert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 150); // Remove from DOM after fade
            }
        }, 3000);
    </script>
</body>
<!-- jQuery (wajib sebelum DataTables) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            responsive: true,
            autoWidth: false,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" // Bahasa Indonesia
            }
        });
    });
</script>

</html>
