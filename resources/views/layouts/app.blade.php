<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Supply Chain Risk Intelligence Platform</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <style>

        *{
            font-family:Inter,Segoe UI,sans-serif;
        }

        body{
            background:#f4f7fb;
            overflow-x:hidden;
        }

        .sidebar{
            position:fixed;
            left:0;
            top:0;
            width:260px;
            height:100vh;
            background:linear-gradient(180deg,#0f172a,#1e293b);
            color:#fff;
            overflow-y:auto;
            z-index:1000;
            box-shadow:8px 0 25px rgba(0,0,0,.15);
        }

        .brand{
            padding:28px 20px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,.08);
        }

        .brand h4{
            margin:0;
            font-weight:700;
        }

        .brand i{

            display:block;
            margin:auto;

        }

        .brand hr{

            opacity:.15;

        }

        .sidebar::-webkit-scrollbar{

            width:6px;

        }

        .sidebar::-webkit-scrollbar-thumb{

            background:#475569;
            border-radius:20px;

        }

        .menu a i{

            font-size:18px;
            width:22px;
            text-align:center;

        }

        .menu a{

            letter-spacing:.2px;

        }

        .menu a:hover{

            box-shadow:0 10px 20px rgba(37,99,235,.25);

        }

        .brand small{
            color:#94a3b8;
        }

        .menu{
            padding:15px;
        }

        .menu a{
            display:flex;
            align-items:center;
            gap:12px;
            color:#cbd5e1;
            text-decoration:none;
            padding:13px 16px;
            margin-bottom:8px;
            border-radius:12px;
            transition:.25s;
            font-weight:500;
        }

        .menu a:hover,
        .menu a.active{
            background:#2563eb;
            color:#fff;
            transform:translateX(4px);
        }

        .content{
            margin-left:260px;
            min-height:100vh;
        }

        .topbar{
            height:74px;
            background:#fff;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 30px;
            box-shadow:0 3px 15px rgba(0,0,0,.06);
        }

        .topbar h5{
            font-weight:700;
            margin:0;
        }

        .admin-box{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .avatar{
            width:42px;
            height:42px;
            border-radius:50%;
            background:#2563eb;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
        }

        .page{
            padding:30px;
        }

        .card{
            border:none;
            border-radius:18px;
            transition:.3s;
            box-shadow:0 10px 30px rgba(0,0,0,.06);
        }

        .card:hover{
            transform:translateY(-6px);
            box-shadow:0 18px 40px rgba(0,0,0,.12);
        }

        .table{
            border-radius:12px;
            overflow:hidden;
        }

        .badge{
            padding:8px 12px;
            border-radius:30px;
        }

        footer{
            padding:20px;
            text-align:center;
            color:#64748b;
            font-size:14px;
        }

        #loader{
            position:fixed;
            inset:0;
            background:white;
            display:flex;
            justify-content:center;
            align-items:center;
            z-index:99999;
        }

        .spinner-border{
            width:3rem;
            height:3rem;
        }

        @media(max-width:992px){

            .sidebar{
                position:relative;
                width:100%;
                height:auto;
            }

            .content{
                margin-left:0;
            }

            .topbar{
                padding:15px;
            }

            .page{
                padding:20px;
            }

        }

    </style>

</head>

<body>

<div id="loader">

<div class="text-center">

<div class="spinner-border text-primary mb-3"></div>

<h6>

Loading Dashboard...

</h6>

</div>

</div>

<div class="sidebar">

    <div class="brand">

        <i class="bi bi-globe-americas fs-1 text-info"></i>

        <h4 class="mt-2">
            Global SCRI
        </h4>

        <small>
            Supply Chain Risk Intelligence
        </small>

        <hr class="border-secondary">

        <div class="small text-secondary">
            Enterprise Monitoring System
        </div>

    </div>

    <div class="menu">

        <a class="{{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a class="{{ request()->routeIs('countries.*')?'active':'' }}" href="{{ route('countries.index') }}">
            <i class="bi bi-globe2"></i>
            Countries
        </a>

        <a class="{{ request()->routeIs('weather.*')?'active':'' }}" href="{{ route('weather.index') }}">
            <i class="bi bi-cloud-sun"></i>
            Weather
        </a>

        <a class="{{ request()->routeIs('currency.*')?'active':'' }}" href="{{ route('currency.index') }}">
            <i class="bi bi-currency-exchange"></i>
            Currency
        </a>

        <a class="{{ request()->routeIs('news.*')?'active':'' }}" href="{{ route('news.index') }}">
            <i class="bi bi-newspaper"></i>
            News
        </a>

        <a class="{{ request()->routeIs('risk.*')?'active':'' }}" href="{{ route('risk.index') }}">
            <i class="bi bi-exclamation-triangle"></i>
            Risk
        </a>

        <a class="{{ request()->routeIs('ports.*')?'active':'' }}" href="{{ route('ports.index') }}">
            <i class="bi bi-anchor"></i>
            Ports
        </a>

        <a class="{{ request()->routeIs('comparison.*')?'active':'' }}" href="{{ route('comparison.index') }}">
            <i class="bi bi-bar-chart-line"></i>
            Comparison
        </a>

        <a class="{{ request()->routeIs('favorites.*')?'active':'' }}" href="{{ route('favorites.index') }}">
            <i class="bi bi-star-fill"></i>
            Favorite Monitoring
        </a>

        <a class="{{ request()->routeIs('settings.*')?'active':'' }}" href="{{ route('settings.index') }}">
            <i class="bi bi-gear-fill"></i>
            Settings
        </a>

    </div>

</div>

<div class="content">

    <div class="topbar">

        <div>

            <h4 class="fw-bold mb-0">
                Dashboard
            </h4>

            <small class="text-secondary">

                Welcome back Administrator 👋

            </small>

        </div>

        <div class="d-flex align-items-center gap-4">

            <div class="text-end">

                <div class="fw-bold">

                    {{ now()->format('l') }}

                </div>

                <small class="text-muted">

                    {{ now()->format('d F Y') }}

                </small>

            </div>

            <div class="avatar">

                <i class="bi bi-person-fill"></i>

            </div>

        </div>

    </div>

    <div class="page">
        @yield('content')
    </div>

   <footer>

    <div class="fw-bold">

    Global Supply Chain Risk Intelligence Platform

    </div>

    <div class="small">

    Built with Laravel 12 • Bootstrap 5 • OpenStreetMap • ChartJS

    </div>

    <div class="mt-2 text-secondary">

    © {{ date('Y') }}

    </div>

    </footer>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

window.addEventListener('load',function(){
    document.getElementById('loader').style.display='none';
});

</script>

@stack('scripts')

</body>
</html>