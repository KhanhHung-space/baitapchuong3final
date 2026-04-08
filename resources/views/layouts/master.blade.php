<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Course Management')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root {
            color-scheme: light;
            color: #0f172a;
            background: #f8fafc;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #f1f5f9; }
        .topbar {
            background: #0f172a;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 20;
            box-shadow: 0 12px 32px rgba(15,23,42,.12);
        }
        .topbar .brand { font-size: 1.2rem; font-weight: 700; letter-spacing: .02em; }
        .topbar nav { display: flex; flex-wrap: wrap; gap: .5rem; }
        .topbar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: .55rem 1rem;
            border-radius: 999px;
            transition: background .2s, color .2s;
            font-size: .95rem;
        }
        .topbar a:hover,
        .topbar a.active {
            background: rgba(255,255,255,.08);
            color: #fff;
        }
        .page-shell { max-width: 1180px; margin: 0 auto; padding: 1.5rem; }
        .card { background: #fff; border-radius: 1.2rem; box-shadow: 0 20px 45px rgba(15,23,42,.08); overflow: hidden; }
        .card-header { background: linear-gradient(135deg, #2563eb, #8b5cf6); color: #fff; padding: 1.4rem 1.6rem; display: flex; align-items: center; gap: .75rem; font-weight: 700; font-size: 1.05rem; }
        .card-body { padding: 1.75rem; }
        .form-group { margin-bottom: 1.5rem; }
        .grid-cols-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
        .grid-cols-2 > .form-group:last-child { margin-bottom: 0; }
        .form-label { display: block; margin-bottom: .5rem; font-size: .95rem; font-weight: 600; color: #334155; }
        .form-control,
        .form-select,
        .form-textarea { width: 100%; padding: .95rem 1rem; border: 1px solid #cbd5e1; border-radius: .95rem; background: #f8fafc; color: #0f172a; font-size: .95rem; transition: border-color .2s, box-shadow .2s; }
        .is-invalid { border-color: #dc2626 !important; }
        .form-control:focus,
        .form-select:focus,
        .form-textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37,99,235,.12); }
        .form-textarea { min-height: 140px; resize: vertical; }
        .input-group { position: relative; }
        .input-addon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none; }
        .input-group .form-control { padding-left: 3rem; }
        .form-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; padding: .65rem 1rem; border-radius: .85rem; border: 1px solid transparent; font-weight: 600; font-size: .92rem; line-height: 1.2; text-decoration: none; cursor: pointer; transition: transform .2s, box-shadow .2s, background .2s; }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary { background: #2563eb; color: #fff; border-color: transparent; }
        .btn-secondary { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }
        .btn-success { background: #16a34a; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-light { background: #fff; color: #334155; border-color: #cbd5e1; }
        .btn-sm { padding: .5rem .85rem; font-size: .85rem; }
        .alert { border-radius: 1rem; padding: 1rem 1.25rem; margin-bottom: 1.5rem; font-size: .95rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .table-responsive { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .table th, .table td { padding: 1rem 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .table th { background: #f8fafc; color: #0f172a; font-weight: 700; }
        .table tbody tr:hover { background: #f8fafc; }
        .table-actions { display: flex; gap: .5rem; flex-wrap: wrap; }
        .page-title { font-size: 1.6rem; font-weight: 700; margin-bottom: .75rem; color: #0f172a; }
        @media (max-width: 768px) { .topbar { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="brand">Course Management System</div>
        <nav>
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.index') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('courses.lessons.index',['course'=>1]) }}" class="{{ request()->routeIs('courses.lessons.*') ? 'active' : '' }}">Lessons</a>
            <a href="{{ route('courses.enrollments.index',['course'=>1]) }}" class="{{ request()->routeIs('courses.enrollments.*') ? 'active' : '' }}">Enrollments</a>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        </nav>
    </div>
    <main class="page-shell">
        @include('components.alert')
        @yield('content')
    </main>
</body>
</html>
