<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KinetixVault')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #101010;
            color: #f5f5f5;
        }

        nav {
            background: #171717;
            padding: 22px 7%;
            display: flex;
            align-items: center;
            gap: 35px;
            border-bottom: 1px solid #333;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        nav a:first-child {
            color: #d5ad65;
            font-size: 22px;
            letter-spacing: 2px;
            margin-right: auto;
        }

        nav a:hover {
            color: #d5ad65;
        }

        .container {
            max-width: 1300px;
            margin: 45px auto;
            padding: 0 25px;
            min-height: 70vh;
        }

        h1 {
            color: #d5ad65;
            margin-bottom: 18px;
            font-size: 32px;
        }

        h2 {
            color: #d5ad65;
            margin-bottom: 15px;
        }

        p {
            color: #aaa;
            line-height: 1.7;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            background: #d5ad65;
            color: #111;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover {
            background: #f0c982;
        }

        .card {
            background: #1b1b1b;
            padding: 25px;
            border: 1px solid #333;
            border-radius: 10px;
            margin-top: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 850px;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #333;
            text-align: left;
        }

        th {
            background: #292929;
            color: #d5ad65;
        }

        td {
            color: #ddd;
        }

        tr:hover {
            background: #242424;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            background: #222;
            color: white;
            border: 1px solid #444;
            border-radius: 5px;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #d5ad65;
        }

        label {
            color: #ddd;
            font-weight: bold;
        }

        .success {
            background: #183b29;
            color: #8ee0ad;
            padding: 14px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            color: #ff7777;
            margin-bottom: 12px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .danger {
            background: #b83232;
            color: white;
        }

        .danger:hover {
            background: #e04444;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #777;
            background: #171717;
            border-top: 1px solid #333;
        }

        @media(max-width: 600px) {
            nav {
                padding: 18px;
                gap: 15px;
                flex-wrap: wrap;
            }

            nav a:first-child {
                width: 100%;
            }

            .container {
                margin: 30px auto;
                padding: 0 15px;
            }

            h1 {
                font-size: 25px;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <nav>
        <a href="{{ url('/') }}">KINETIXVAULT</a>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('categories.index') }}">Categories</a>
        <a href="{{ route('products.index') }}">Products</a>
    </nav>

    <main class="container">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        &copy; {{ date('Y') }} KinetixVault. All Rights Reserved.
    </footer>

</body>
</html>
