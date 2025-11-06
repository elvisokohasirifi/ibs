<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Impact Bible School</title>

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <style>
        body {
            background-color: #ffffff;
            color: #232323;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-left: 5%;
            padding-right: 5%;
        }
        .content {
            text-align: center;
        }
        .title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 30px;
        }
        .btn-backpack {
            /* Backpack's default purple color approx */
            background-color: #7c69ef;
            border: 1px solid #7c69ef;
            color: #ffffff;
            padding: 12px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            display: inline-block;
        }
        .btn-backpack:hover {
            background-color: #6a59cc;
            border-color: #6a59cc;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1 class="title">Welcome to Impact Bible School</h1>

        @if (backpack_auth()->check())
            <a href="{{ backpack_url('dashboard') }}" class="btn-backpack">Home</a>
        @else
            <a href="{{ backpack_url('login') }}" class="btn-backpack">Login</a>
        @endif
    </div>
</body>
</html>