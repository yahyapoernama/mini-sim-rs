<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mini SIM RS</title>
    <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
    <x-layouts.styles />
    @stack('styles')
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-header-position="fixed">
        <!-- Sidebar Start -->
        <x-layouts.partials.sidebar />
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <x-layouts.partials.header />
            <!--  Header End -->
            <div class="body-wrapper-inner">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    @stack('modals')
    <x-layouts.scripts />
    @stack('scripts')
</body>

</html>
