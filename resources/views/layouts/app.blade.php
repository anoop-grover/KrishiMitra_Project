<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KrishiMitra')</title>
    <style>
        :root { --leaf:#256d3b; --field:#d99b2b; --ink:#1b2a22; --muted:#65736a; --line:#d9e2dc; --soft:#f6faf5; --danger:#a33a2f; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial, Helvetica, sans-serif; color:var(--ink); background:#fbfdf9; }
        a { color:inherit; text-decoration:none; }
        .topbar { background:#fff; border-bottom:1px solid var(--line); position:sticky; top:0; z-index:10; }
        .nav { max-width:1280px; margin:auto; display:flex; align-items:center; justify-content:space-between; padding:14px 20px; gap:18px; }
        .brand { font-weight:800; font-size:22px; color:var(--leaf); }
        .navlinks { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
        .navlinks a { padding:9px 12px; border-radius:6px; color:#314238; font-size:14px; }
        .app { max-width:1280px; margin:auto; display:grid; grid-template-columns:230px minmax(0, 1fr); }
        .sidebar { min-height:calc(100vh - 62px); background:#fff; border-right:1px solid var(--line); padding:18px 12px; }
        .sidebar a { display:block; padding:10px 12px; border-radius:6px; margin-bottom:5px; color:#405349; }
        .sidebar a:hover, .navlinks a:hover, .active { background:var(--soft); color:var(--leaf); }
        .shell { padding:28px 22px 48px; min-width:0; }
        .hero { min-height:260px; display:grid; grid-template-columns:1.2fr .8fr; gap:24px; align-items:center; padding:34px; border-radius:8px; background:linear-gradient(115deg,#eff8ef 0%,#fff9eb 55%,#e8f4ff 100%); border:1px solid var(--line); }
        h1 { margin:0 0 10px; font-size:38px; line-height:1.08; }
        h2 { margin:0 0 16px; font-size:25px; }
        h3 { margin:0 0 10px; font-size:18px; }
        p { color:var(--muted); line-height:1.55; }
        .hero-art { min-height:210px; border-radius:8px; background:linear-gradient(180deg,rgba(37,109,59,.12),rgba(217,155,43,.18)), url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80') center/cover; }
        .grid { display:grid; gap:18px; }
        .grid-2 { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .grid-3 { grid-template-columns:repeat(3,minmax(0,1fr)); }
        .grid-4 { grid-template-columns:repeat(4,minmax(0,1fr)); }
        .card { background:#fff; border:1px solid var(--line); border-radius:8px; padding:18px; box-shadow:0 8px 22px rgba(37,109,59,.06); }
        .stat { display:flex; flex-direction:column; gap:6px; }
        .stat strong { font-size:30px; color:var(--leaf); }
        .section { margin-top:26px; }
        .toolbar { display:flex; align-items:center; justify-content:space-between; gap:14px; margin-bottom:16px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; border:0; border-radius:6px; padding:10px 14px; background:var(--leaf); color:white; font-weight:700; cursor:pointer; }
        .btn.secondary { background:#fff; color:var(--leaf); border:1px solid var(--leaf); }
        .btn.warning { background:var(--danger); }
        .badge { display:inline-block; padding:5px 9px; border-radius:999px; background:#eef6ef; color:var(--leaf); font-size:12px; font-weight:700; }
        .badge.High, .badge.Severe { background:#fff1e8; color:#a34d12; }
        table { width:100%; border-collapse:collapse; background:#fff; border:1px solid var(--line); border-radius:8px; overflow:hidden; }
        th, td { padding:13px; text-align:left; border-bottom:1px solid var(--line); vertical-align:top; }
        th { background:var(--soft); color:#405349; font-size:13px; }
        form { margin:0; }
        label { display:block; font-weight:700; margin-bottom:7px; color:#30443a; }
        input, select, textarea { width:100%; padding:11px 12px; border:1px solid #cbd8d0; border-radius:6px; font:inherit; background:#fff; }
        textarea { min-height:110px; resize:vertical; }
        .field { margin-bottom:15px; }
        .alert { padding:13px 15px; border-radius:6px; margin-bottom:16px; border:1px solid; }
        .alert.success { background:#eff9f0; border-color:#b6dfbf; color:#245b30; }
        .alert.error { background:#fff0ec; border-color:#f0b9a9; color:#8f2f21; }
        .errors { margin:0; padding-left:18px; }
        .actions { display:flex; gap:8px; flex-wrap:wrap; }
        .mini { font-size:13px; color:var(--muted); }
        .result-score { font-size:52px; font-weight:800; color:var(--leaf); }
        .footer { border-top:1px solid var(--line); padding:20px; text-align:center; color:var(--muted); }
        @media (max-width:760px) {
            .app, .hero, .grid-2, .grid-3, .grid-4 { grid-template-columns:1fr; }
            .sidebar { min-height:auto; border-right:0; border-bottom:1px solid var(--line); }
            h1 { font-size:30px; }
            .nav { align-items:flex-start; flex-direction:column; }
            table { display:block; overflow-x:auto; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="nav">
            <a class="brand" href="{{ route('dashboard') }}">{{ $projectName ?? 'KrishiMitra' }}</a>
            <div class="navlinks">
                @auth
                    <span class="badge">Alerts {{ $unreadAlertCount ?? 0 }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn secondary">Logout</button></form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </nav>
    </header>

    <div class="app">
        <aside class="sidebar">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('crops.index') }}">Crops CRUD</a>
            <a href="{{ route('crops.recommendations') }}">Recommendations</a>
            <a href="{{ route('crops.analytics') }}">Analytics</a>
            <a href="{{ route('crops.calendar') }}">Calendar</a>
            <a href="{{ route('farmers.index') }}">Farmers</a>
            <a href="{{ route('weather.index') }}">Weather</a>
            <a href="{{ route('weather.logs') }}">Weather Logs</a>
            <a href="{{ route('pests.index') }}">Pest Alerts</a>
            <a href="{{ route('pests.identify') }}">Pest Report</a>
            <a href="{{ route('advisory.index') }}">Advisories</a>
            <a href="{{ route('alerts.index') }}">Alerts</a>
            <a href="{{ route('profile.show') }}">Profile</a>
            <a href="{{ route('reports.index') }}">Reports</a>
            <a href="{{ route('contact.create') }}">Support</a>
        </aside>

        <main class="shell">
            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert error">
                    <strong>Please fix the following:</strong>
                    <ul class="errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <footer class="footer">Crop Advisory and Farmer's Companion | MVC Laravel Academic Project</footer>
</body>
</html>
