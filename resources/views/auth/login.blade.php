<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-[0_0_40px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">
        <div class="p-8 text-center bg-gradient-to-b from-blue-50/50 to-white">
            <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl mx-auto shadow-lg shadow-blue-200 mb-4 transform -rotate-3 hover:rotate-0 transition-transform">
                <i class="fas fa-box-open"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">POS Pinjam</h1>
            <p class="text-gray-500 text-sm mt-1">Silakan masuk ke akun Anda</p>
        </div>

        <div class="px-8 pb-8">
            @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl flex items-start gap-3 text-sm">
                <i class="fas fa-exclamation-circle mt-0.5"></i>
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Akses</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Contoh: admin@gmail.com"
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password" required placeholder="Masukkan password"
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-medium transition-all shadow-lg shadow-blue-200 transform hover:-translate-y-0.5">
                        Masuk Sekarang
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-xs text-gray-400">
                <p>Aplikasi POS Peminjaman Barang &copy; {{ date('Y') }}</p>
                <div class="mt-2 text-gray-500">
                    <span class="font-medium text-gray-700">Gunakan akun demo:</span><br>
                    Admin: <code class="bg-gray-100 px-1 py-0.5 rounded">admin@gmail.com</code> / <code class="bg-gray-100 px-1 py-0.5 rounded">12345</code><br>
                    User: <code class="bg-gray-100 px-1 py-0.5 rounded">user@gmail.com</code> / <code class="bg-gray-100 px-1 py-0.5 rounded">12345678</code>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
