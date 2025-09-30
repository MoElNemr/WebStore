<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{asset('admin/css/bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('admin/css/remixicon/remixicon.css')}}">
    <link rel="stylesheet" href="{{asset('admin/css/datatables.min.css')}}">
    @stack('styles')
</head>
<body>

    @include('admin.layouts.header')
    @yield('content')
    @include('admin.layouts.footer')

    <script src="{{ asset('admin/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('admin/js/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('admin/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/js/datatables.min.js') }}"></script>
    <script src="{{ asset('admin/js/scripts.js') }}"></script>
    <script src="{{ asset('admin/js/statistics.js') }}"></script>
    @stack('scripts')
</body>
</html>
