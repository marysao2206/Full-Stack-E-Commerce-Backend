<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShopAdmin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #0a0a0f; color: #e0e0e0; }
        .sidebar-link {
            transition: all 0.3s ease;
            text-decoration: none;
            cursor: pointer;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            padding: 10px 16px !important;
            border-radius: 8px !important;
            color: #888 !important;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.05);
            color: #fff !important;
        }
        .sidebar-link.active {
            background: rgba(108,92,231,0.1);
            color: #a29bfe !important;
            border-left: 3px solid #6c5ce7;
        }
        .sidebar-link i {
            width: 20px;
            text-align: center;
        }
        .stat-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .stat-card:hover {
            border-color: rgba(108,92,231,0.2);
            transform: translateY(-2px);
        }
        .status-badge {
            padding: 2px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-badge.pending {
            background: rgba(253,203,110,0.1);
            color: #fdcb6e;
        }
        .status-badge.processing {
            background: rgba(9,132,227,0.1);
            color: #0984e3;
        }
        .status-badge.shipped {
            background: rgba(108,92,231,0.1);
            color: #a29bfe;
        }
        .status-badge.delivered {
            background: rgba(0,184,148,0.1);
            color: #00b894;
        }
        .status-badge.cancelled {
            background: rgba(231,76,60,0.1);
            color: #e74c3c;
        }
        .admin-table tr {
            transition: all 0.3s ease;
        }
        .admin-table tr:hover td {
            background: rgba(255,255,255,0.02);
        }
        .admin-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12px;
            text-transform: uppercase;
            color: #666;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .admin-table td {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#0f0f1a] border-r border-white/5 fixed h-full overflow-y-auto">
            <div class="flex items-center gap-3 px-4 py-5 border-b border-white/5">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] flex items-center justify-center text-white font-bold">
                    <i class="fas fa-store"></i>
                </div>
                <span class="text-xl font-bold">ShopAdmin</span>
            </div>

            <nav class="p-3 space-y-1">
                <a href="{{ url('/admin/dashboard') }}" class="sidebar-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                <a href="{{ url('/admin/categories') }}" class="sidebar-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="{{ url('/admin/products') }}" class="sidebar-link {{ request()->is('admin/products*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="{{ url('/admin/orders') }}" class="sidebar-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a href="{{ url('/admin/users') }}" class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="{{ url('/admin/reviews') }}" class="sidebar-link {{ request()->is('admin/reviews*') ? 'active' : '' }}">
                    <i class="fas fa-star"></i> Reviews
                </a>
                <a href="{{ url('/admin/settings') }}" class="sidebar-link {{ request()->is('admin/settings*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <hr class="border-white/5 my-3">
                <form action="{{ url('/admin/logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:bg-red-500/10 hover:text-red-300">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 min-h-screen">
            <header class="sticky top-0 z-50 bg-[#0a0a0f]/90 backdrop-blur-lg border-b border-white/5 px-6 py-4 flex justify-between items-center">
                <div>
                    <h1 class="text-xl font-bold">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-sm text-gray-500">@yield('breadcrumb', 'Dashboard')</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="text-sm font-medium">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            <div class="p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400 text-sm">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>