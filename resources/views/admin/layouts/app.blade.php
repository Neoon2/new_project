<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>J4WIN Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'poppins', serif;
            background: #f6fafd;
        }

        .sidebar-link.active {
            background: #ff6b35;
            color: #fff;
            font-family: 'times new roman', serif;
        }

        .sidebar-link {
            transition: background 0.2s, color 0.2s;
        }

        .card {
            background: #eafaf3;
            border-radius: 16px;
            box-shadow: 0 2px 8px #0001;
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
