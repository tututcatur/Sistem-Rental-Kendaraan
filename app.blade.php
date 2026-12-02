
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - RentCar</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #263445;
        }

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #172b4d;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #dce5f2;
            text-decoration: none;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #304d78;
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px #00000008;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            color: #2457a7;
            margin-top: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e8edf3;
        }

        th {
            background: #f4f7fb;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .primary { background: #2457a7; }
        .warning { background: #e6a23c; }
        .danger { background: #dc4545; }
        .success { background: #219768; }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d5dce6;
            border-radius: 6px;
            font-size: 14px;
        }

        .alert {
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #d9f5e6;
            color: #176b40;
        }

        .alert-danger {
            background: #ffe0e0;
            color: #a52b2b;
        }

        .error {
            color: #d52e2e;
            font-size: 13px;
            margin-top: 5px;
        }

        .badge {
            padding: 5px 9px;
            border-radius: 5px;
            background: #e5efff;
            color: #2457a7;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .card {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">RentCar.</div>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('pelanggan.index') }}">Data Pelanggan</a>
        <a href="{{ route('kendaraan.index') }}">Data Kendaraan</a>
        <a href="{{ route('penyewaan.index') }}">Data Penyewaan</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <strong>@yield('heading', 'Sistem Informasi Rental Kendaraan')</strong>
            <div style="font-size:13px; color:#777; margin-top:5px;">
                Sistem Pengelolaan Penyewaan Mobil dan Motor
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan input:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
