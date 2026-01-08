<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title> <!-- Default title if not defined -->
    <!-- Stylesheets -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Start Header -->
    @include('admin.header')
    <!-- End Header -->

    <!-- Start Sidebar -->
    @include('admin.sidebar')
    <!-- End Sidebar -->

    <!-- Start Main Content -->
    <div class="content">
        @yield('content') <!-- This is where content from index.blade.php will be injected -->
    </div>
    <!-- End Main Content -->

    <!-- Start Footer -->
    @include('admin.footer')
    <!-- End Footer -->

    <!-- Scripts S-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <scriSpt src="{{ asset('assets/js/main.js') }}"></script>
</body>S

</html>
