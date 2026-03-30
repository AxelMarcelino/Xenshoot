<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Xenshoot')</title>
    <style>
        * { box-sizing: border-box; }
        :root{
            --bg: #0b1220;
            --panel: #0f172a;
            --panel-2: #111c33;
            --text: #e5e7eb;
            --muted: #a7b0c0;
            --border: rgba(148, 163, 184, .18);
            --shadow: 0 10px 30px rgba(0, 0, 0, .35);
            --accent: #facc15; /* yellow */
            --link: #60a5fa;
            --link-hover: #93c5fd;
            --danger: #ef4444;
            --success: #22c55e;
        }

        body { font-family: Arial, sans-serif; background: radial-gradient(1200px 700px at 30% 10%, #122040 0%, var(--bg) 55%); margin: 0; color: var(--text); }
        .layout { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; transition: grid-template-columns .25s ease; }
        .sidebar { background: #0b1020; color: #fff; padding: 20px 16px; border-right: 1px solid rgba(255,255,255,.06); transition: padding .25s ease; position: relative; }
        body.sidebar-collapsed .layout { grid-template-columns: 72px 1fr; }
        body.sidebar-collapsed .sidebar { padding: 20px 10px; }
        body.sidebar-collapsed .brand { display: none; }
        body.sidebar-collapsed .menu { display: none; }
        body.sidebar-collapsed .logout-form { display: none; }

        .sidebar-toggle {
            position: absolute;
            top: 14px;
            right: 12px;
            width: 34px;
            height: 34px;
            border: 1px solid rgba(255,255,255,.12);
            background: rgba(255, 255, 255, .04);
            color: #fff;
            border-radius: 10px;
            padding: 0;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color .2s ease, transform .05s ease;
        }
        .sidebar-toggle:hover { background: rgba(255, 255, 255, .07); }
        .sidebar-toggle:active { transform: scale(.98); }
        .burger-lines { display: flex; flex-direction: column; gap: 4px; }
        .burger-lines .line {
            width: 16px;
            height: 2px;
            background: rgba(255,255,255,.92);
            border-radius: 2px;
        }

        .brand { margin: 0 0 22px; font-size: 20px; letter-spacing: .3px; }
        .brand .accent { color: var(--accent); }
        .menu { display: flex; flex-direction: column; gap: 10px; }
        .menu a {
            display: block;
            text-decoration: none;
            color: var(--text);
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 10px;
            padding: 11px 12px;
            font-weight: 700;
        }
        .menu a:hover { background: rgba(255, 255, 255, .07); }
        .menu a.active {
            border-color: rgba(250, 204, 21, .35);
            box-shadow: 0 0 0 3px rgba(250, 204, 21, .08);
        }
        .logout-form { margin-top: 10px; }
        .logout-btn {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 11px 12px;
            background: rgba(239, 68, 68, .14);
            border: 1px solid rgba(239, 68, 68, .32);
            color: #fff;
            cursor: pointer;
            font-weight: 700;
            text-align: left;
        }
        .logout-btn:hover { background: rgba(239, 68, 68, .22); }

        .content { padding: 26px; }
        .card { background: linear-gradient(180deg, rgba(17, 28, 51, .92) 0%, rgba(15, 23, 42, .92) 100%); border-radius: 14px; padding: 24px; box-shadow: var(--shadow); border: 1px solid var(--border); }
        h1 { margin: 0; }
        p { color: var(--muted); }

        .table-wrap {
            margin-top: 18px;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: rgba(15, 23, 42, .6);
        }
        table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 760px; }
        th, td { text-align: left; padding: 14px 12px; font-size: 14px; vertical-align: middle; }
        th {
            background: linear-gradient(180deg, rgba(255,255,255,.06) 0%, rgba(255,255,255,.03) 100%);
            color: var(--text);
            font-weight: 700;
            letter-spacing: .2px;
            border-bottom: 1px solid var(--border);
        }
        th:first-child { border-top-left-radius: 12px; }
        th:last-child { border-top-right-radius: 12px; }
        tbody tr td { border-bottom: 1px solid var(--border); }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:nth-child(even) { background: rgba(255, 255, 255, .02); }
        tbody tr:hover { background: rgba(96, 165, 250, .08); transition: background-color .2s ease; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid rgba(255,255,255,.12);
            background: rgba(255,255,255,.06);
            color: var(--text);
            border-radius: 10px;
            padding: 10px 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { background: rgba(255,255,255,.10); }
        .btn-primary { background: rgba(59, 130, 246, .18); border-color: rgba(59, 130, 246, .35); }
        .btn-primary:hover { background: rgba(59, 130, 246, .26); }
        .btn-danger { background: rgba(239, 68, 68, .14); border-color: rgba(239, 68, 68, .32); }
        .btn-danger:hover { background: rgba(239, 68, 68, .22); }

        .form-row { display: grid; gap: 10px; margin-top: 14px; }
        label { font-weight: 700; color: #dbe3f0; font-size: 14px; }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: rgba(255, 255, 255, .04);
            color: var(--text);
        }
        input:focus {
            outline: none;
            border-color: rgba(96, 165, 250, .65);
            box-shadow: 0 0 0 3px rgba(96, 165, 250, .2);
        }
        .help { color: var(--muted); font-size: 13px; }
        .errors { margin-top: 14px; border: 1px solid rgba(239, 68, 68, .28); background: rgba(239, 68, 68, .10); border-radius: 12px; padding: 12px 14px; color: #fecaca; }

        /* Toast */
        .toast {
            position: fixed;
            top: 18px;
            left: 50%;
            transform: translateX(-50%) translateY(-10px);
            opacity: 0;
            pointer-events: none;
            z-index: 9999;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid rgba(250, 204, 21, .45);
            background: rgba(250, 204, 21, .10);
            color: #fde68a;
            box-shadow: 0 14px 40px rgba(0, 0, 0, .35);
            transition: opacity .2s ease, transform .2s ease;
            max-width: calc(100% - 24px);
        }
        .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Tutup sidebar">
            <span class="burger-lines" aria-hidden="true">
                <span class="line"></span>
                <span class="line"></span>
                <span class="line"></span>
            </span>
        </button>

        <h2 class="brand"><span class="accent">Xen</span>shoot</h2>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Data</a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">User</a>
        </nav>

        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-btn" type="submit">Logout</button>
        </form>
    </aside>

    <main class="content">
        @yield('content')
    </main>
</div>

@php
    $toastMessage = session('login_success') ?? session('toast');
@endphp
@if ($toastMessage)
    <div id="toast" class="toast" role="status" aria-live="polite">{{ $toastMessage }}</div>
    <script>
        (function () {
            var toast = document.getElementById('toast');
            if (!toast) return;
            requestAnimationFrame(function () { toast.classList.add('show'); });
            setTimeout(function () { toast.classList.remove('show'); }, 2600);
        })();
    </script>
@endif

<script>
    (function () {
        var btn = document.getElementById('sidebarToggle');
        if (!btn) return;
        function updateLabel() {
            var collapsed = document.body.classList.contains('sidebar-collapsed');
            btn.setAttribute('aria-label', collapsed ? 'Buka sidebar' : 'Tutup sidebar');
        }
        btn.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapsed');
            updateLabel();
        });
        updateLabel();
    })();
</script>
</body>
</html>

