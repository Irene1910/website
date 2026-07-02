<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ayam Potong Rakyat')</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap-min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles-min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icon.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    @include('layouts.sidebar')
    @include('layouts.navbar')


    <!-- Main Content -->
    <div id="mainContent" class="main-content" style="margin-left:250px">
        @yield('content')
    </div>



    <!-- Bootstrap JS -->
    <script src=" {{ asset('assets/bootstrap-bundle-min.js') }}"></script>
    <script src="{{ asset('assets/jquery-3.7.1.js') }}"></script>
    <script>
    $(document).ready(function() {
        $('#toggleSidebar').click(function() {
            $('.sidebar').toggleClass('show');

            if ($('.sidebar').hasClass('show')) {
                $('#mainContent').css('margin-left', '250px');
            } else {
                $('#mainContent').css('margin-left', '0');
            }
        });

        // Tombol Close
        $('#closeSidebar').click(function() {
            $('.sidebar').removeClass('show');
            $('#mainContent').css('margin-left', '0');
        });
    });
    </script>

    @stack('scripts')
</body>

</html>