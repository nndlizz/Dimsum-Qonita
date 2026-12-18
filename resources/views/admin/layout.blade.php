
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Qonita Food Store - Admin</title>
    <meta name="description" content="Go Dimsum Admin Dashboard">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('template_admin/assets/images/logo.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('template_admin/assets/libs/bootstrap/css/bootstrap.min.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('template_admin/assets/libs/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- ApexCharts CSS -->
    <link rel="stylesheet" href="{{ asset('template_admin/assets/libs/apexcharts/apexcharts.css') }}">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="{{ asset('template_admin/assets/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('template_admin/assets/css/main.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('styles')
</head>

<body>

    @include('admin.sidebar')

    <div class="main-wrapper">

        @include('admin.navbar')

        <main class="flex-fill">
            @yield('content')
        </main>

        @include('admin.footer')

    </div>

    <!-- Bootstrap JS: CUKUP SATU KALI -->
    <script src="{{ asset('template_admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>


    <!-- Bootstrap JS -->
    <script src="{{ asset('template_admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- SweetAlert2 -->

    <!-- SweetAlert2: CUKUP SATU KALI -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ApexCharts -->
    <script src="{{ asset('template_admin/assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Flatpickr -->
    <script src="{{ asset('template_admin/assets/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Dashboard JS -->
    <script src="{{ asset('template_admin/assets/js/dashboard.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded'), function () {
            const sidebar = document.getElementById('sidebar');
            const desktopToggle = document.getElementById('desktop-sidebar-toggle');
            const mobileToggle = document.getElementById('sidebar-toggle');

            if (!sidebar) return;}

            // Toggle sidebar desktop
    <!-- Sidebar Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded'), function () {

            const sidebar = document.getElementById('sidebar');
            const desktopToggle = document.getElementById('desktop-sidebar-toggle');
            const mobileToggle = document.getElementById('sidebar-toggle');
            if (desktopToggle) {
                desktopToggle.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-collapsed');
                });
            }

            // Toggle sidebar mobile
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-mobile-open');
                });
            }


            if (mobileToggle) {
                mobileToggle.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-mobile-open');
                });
            }
        };
    </script>

    @stack('scripts')
    @yield('scripts')

</body>
</html>