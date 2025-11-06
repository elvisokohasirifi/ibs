<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Impact Bible School</title>

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <style>
        body {
            /* Use the local image with a dark overlay for text readability */
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url("{{ asset('ibs.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff; /* White text to contrast with the dark overlay */
        }
        .content {
            text-align: center;
            padding: 20px;
        }
        .title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .btn-backpack {
            background-color: #7c69ef;
            border: 1px solid #7c69ef;
            color: #ffffff;
            padding: 15px 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: inline-block;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-backpack:hover {
            background-color: #6a59cc;
            border-color: #6a59cc;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0,0,0,0.2);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="content">
        <h2 class="title">Impact Bible School</h2>
        <h3 style="padding-bottom: 50px;">Building a strong foundation for practical ministry</h3>

        @if (backpack_auth()->check())
            <a href="{{ backpack_url('dashboard') }}" class="btn-backpack">Go to Dashboard</a>
        @else
            <a href="{{ backpack_url('login') }}" class="btn-backpack">Login</a>
        @endif
    </div>
</body>
</html>