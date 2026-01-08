<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My App')</title> <!-- Default title if not defined -->

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('landing/css/style.css') }}">
    
    @yield('head') <!-- Additional styles or meta tags -->
</head>

<body>
    <!-- Start Header -->
    <header>
        @include('userhome.layouts.header') <!-- Including the header section -->
    </header>
    <!-- End Header -->

    <!-- Main Content Section -->
    <main>
        @yield('content') <!-- Content from specific pages will be injected here -->
    </main>
    <!-- End Main Content -->

    <!-- Start Footer -->
    <footer>
        @include('userhome.footer') <!-- Including the footer section -->
    </footer>
    <!-- End Footer -->

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts') <!-- Additional scripts for specific pages -->
</body>

</html>
