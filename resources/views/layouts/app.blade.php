<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>

        body{
            font-family:Arial;
        }

        .container{
            width:900px;
            margin:auto;
        }

        table{
            border-collapse:collapse;
            width:100%;
        }

        table,th,td{
            border:1px solid #000;
        }

        th,td{
            padding:8px;
        }

        nav{
            padding:15px;
            background:#333;
        }

        nav a{
            color:white;
            margin-right:10px;
            text-decoration:none;
        }

        footer{
            margin-top:30px;
            text-align:center;
        }

    </style>

    @stack('styles')

</head>

<body>

@include('partials.nav')

<div class="container">

@if(session('success'))

<p style="color:green">
{{ session('success') }}
</p>

@endif

@yield('content')

</div>

@include('partials.footer')

@stack('scripts')

</body>
</html>