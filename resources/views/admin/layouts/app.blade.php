<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>J4WIN Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color: var(--text);
            background: var(--bg);
            overflow: hidden
        }

        .layout {
            display: grid;
            grid-template-columns: 240px 1fr;
            min-height: 100vh
        }

        .sidebar {
            background: #ffffff;
            border-right: 1px solid var(--border);
            padding: 16px 12px
        }

        .brand {
            padding: 8px 8px 16px;
            font-weight: 700;
            color: #0a3
        }

        .brand-title {
            font-size: 18px
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: var(--muted);
            text-decoration: none;
            border-radius: 8px
        }

        .nav-ic {
            width: 18px;
            text-align: center;
            font-size: 16px;
            opacity: .9;
            color: #637b88
        }

        .nav-item:hover {
            background: #f6fbf7;
            color: var(--text)
        }

        .nav-item.active {
            background: #e7f8ee;
            color: var(--text);
            border-left: 4px solid var(--brand);
            padding-left: 8px
        }

        .nav-item .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--brand);
            display: inline-block
        }

        .nav-item.active .nav-ic {
            color: var(--brand)
        }
    </style>
</head>

<body>
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        @include('admin.components.navigation', ['activeRoute' => $activeRoute ?? 'admin.dashboard'])

        <!-- Main Content -->
        <main class="flex-1 px-8 py-6">
            <!-- Header -->
            @include('admin.components.header')

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>
</body>

</html>