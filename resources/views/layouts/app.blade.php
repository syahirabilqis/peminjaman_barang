<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Peminjaman Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 w-64 h-full bg-white shadow-[0_0_15px_rgba(0,0,0,0.05)] z-20 flex flex-col transition-transform duration-300">
        <div class="p-6 border-b border-gray-100">
            <h1 class="text-2xl font-bold text-blue-600 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center text-sm shadow-lg shadow-blue-200">
                    <i class="fas fa-box-open"></i>
                </div>
                POS Pinjam
            </h1>
        </div>
        <nav class="flex-1 p-4 space-y-2 mt-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fas fa-home w-5"></i> Dashboard
            </a>
            @if(auth()->user() && auth()->user()->role == 'admin')
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium transition-all {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fas fa-users w-5"></i> Data Users
            </a>
            @endif
            <a href="{{ route('barang.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium transition-all {{ request()->routeIs('barang.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fas fa-cubes w-5"></i> Data Barang
            </a>
            <a href="{{ route('peminjaman.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-xl font-medium transition-all {{ request()->routeIs('peminjaman.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i class="fas fa-hand-holding w-5"></i> Peminjaman
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 min-h-screen flex flex-col">
        <!-- Topbar -->
        <header class="bg-white/80 backdrop-blur-md sticky top-0 px-8 py-4 flex justify-between items-center z-10 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-800 tracking-tight">@yield('title', 'Dashboard')</h2>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="flex flex-col items-end">
                        <span class="font-semibold text-sm text-gray-800">{{ auth()->user() ? auth()->user()->nama : 'Guest' }}</span>
                        <span class="text-xs text-gray-500 capitalize">{{ auth()->user() ? auth()->user()->role : '' }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-blue-200">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                </div>
                
                <div class="h-6 w-px bg-gray-200"></div>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-500 transition-colors flex items-center gap-2 text-sm font-medium">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Content Page -->
        <div class="p-8 flex-1 w-full max-w-7xl mx-auto">
            @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl flex items-center gap-3 shadow-sm">
                <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl flex items-center gap-3 shadow-sm">
                <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </div>
    </main>

</body>
</html>
